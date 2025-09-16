<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SosialEkonomi;
use App\Models\FuzzyMamdani;
use Carbon\Carbon;

class FuzzyMamdaniController extends Controller
{
    public function index() {
        $data = array(
            'title' => "Hasil Kelayakan",
            'menuKelayakan' => "active",
            'fuzzy_mamdani' => FuzzyMamdani::with('sosial_ekonomi.siswa')->orderBy('status', 'asc')->get(),
        );
        return view('operator.fuzzy_mamdani.index', $data);
    }

    /**
     * Proses fuzzy Mamdani lengkap (fuzzifikasi -> inferensi -> agregasi -> defuzzifikasi centroid)
     */
    public function proses($id_sosial_ekonomi)
    {
        $sudahAda = FuzzyMamdani::where('id_sosial_ekonomi', $id_sosial_ekonomi)->exists();
        if ($sudahAda) {
            return redirect()->back()->with('error', 'Data Sudah pernah Diproses');
        }

        $se = SosialEkonomi::findOrFail($id_sosial_ekonomi);

        // --- Ambil crisp input dari DB (sesuaikan nama kolom anda) ---
        $penghasilan = (int) $se->jml_penghasilan; // asumsi rupiah (integer)
        $tanggungan  = (int) $se->tanggungan;
        $tt_str      = $se->tempat_tinggal;        // 'milik'|'kontrak'|'numpang'
        $aset_str    = $se->aset;                  // enum as provided
        $prioritas_crisp = $this->crispPrioritas($se); // 0 / 0.5 / 1

        // --- Map kategori ke numeric untuk MF jika perlu ---
        $tt_val   = $this->mapTempatTinggal($tt_str); // 0,1,2
        $aset_val = $this->mapAset($aset_str);        // 0..3

        // --- FUZZIFIKASI: menghasilkan derajat keanggotaan 0..1 ---
        $muPeng  = $this->mfPenghasilan($penghasilan);    // rendah, sedang, tinggi
        $muTang  = $this->mfTanggungan($tanggungan);      // sedikit, sedang, banyak
        $muTT    = $this->mfTempatTinggal($tt_val);       // milik, kontrak, numpang
        $muAset  = $this->mfAset($aset_val);              // sedikit, sedang, banyak
        $muPrio  = $this->mfPrioritas($prioritas_crisp);  // rendah, sedang, tinggi

        // --- RULE BASE ---
        $rulesDes = include app_path('Rules/rulesDef.php');
        // $rulesDef =[];
        // if (($handle = fopen(app_path('Rules/rules_fuzzy_beasiswa.csv'), 'r')) !== false) {
        //     fgetcsv($handle);
        //     while (($data = fgetcsv($handle)) !== false) {
        //         $rulesDef[] = $data;
        //     }
        //     fclose($handle);
        // }

        // Kalkulasi alpha tiap rule
        $outputAlphas = ['rendah'=>[], 'sedang'=>[], 'tinggi'=>[]];
        foreach ($rulesDef as $r) {
            list($p, $t, $tt, $a, $pr, $out) = $r;

            $alpha = min(
                $muPeng[$p] ?? 0,
                $muTang[$t] ?? 0,
                $muTT[$tt] ?? 0,
                $muAset[$a] ?? 0,
                $muPrio[$pr] ?? 0
            );

            $outputAlphas[$out][] = $alpha;
        }

        // Agregasi per output (max dari semua rule yang hasilkan output yg sama)
        $alphaLow  = !empty($outputAlphas['rendah']) ? max($outputAlphas['rendah']) : 0.0;
        $alphaMed  = !empty($outputAlphas['sedang']) ? max($outputAlphas['sedang']) : 0.0;
        $alphaHigh = !empty($outputAlphas['tinggi']) ? max($outputAlphas['tinggi']) : 0.0;

        // --- DEFUZZIFIKASI CENTROID (domain z: 0..100) ---
        $zStar = $this->centroid(function($z) use ($alphaLow, $alphaMed, $alphaHigh) {
            $muLow  = min($alphaLow,  $this->outRendah($z));
            $muMed  = min($alphaMed,  $this->outSedang($z));
            $muHigh = min($alphaHigh, $this->outTinggi($z));
            return max($muLow, $muMed, $muHigh);
        }, 0, 100, 1);

        $hasil_fuzzy = round($zStar, 2);
        $status = $hasil_fuzzy >= 60 ? 'layak' : 'tidak_layak';

        // --- SIMPAN HASIL KE TABEL fuzzy_mamdani (sesuaikan kolom) ---
        FuzzyMamdani::updateOrCreate(
            ['id_sosial_ekonomi' => $se->id_sosial_ekonomi],
            [
                'nilai_penghasilan' => (float) $penghasilan,
                'nilai_tanggungan' => (float) $tanggungan,
                'nilai_tempat_tinggal' => (int) $tt_val,
                'nilai_aset' => (int) $aset_val,
                'nilai_prioritas' => (float) $prioritas_crisp,
                'hasil_fuzzy' => (float) $hasil_fuzzy,
                'status' => $status,
                'tgl_proses' => Carbon::now()->toDateString()
            ]
        );

        return redirect()->route('fuzzy_mamdani')->with('succes', "Perhitungan selesai: {$hasil_fuzzy} ({$status})");
    }

    /* =========================
       FUNGSI F U Z Z I F I K A S I
       ========================= */

    private const PENGHASILAN_LOW_MAX     = 2000000;
    private const PENGHASILAN_MEDIAN      = 3000000;
    private const PENGHASILAN_HIGH_MIN    = 4000000;

    private const TANGGUNGAN_LOW_MAX      = 2;
    private const TANGGUNGAN_MEDIAN       = 3;
    private const TANGGUNGAN_HIGH_MIN     = 4;

    /* =========================
       MEMBERSHIP FUNCTION INPUT
       ========================= */
    private function mfPenghasilan(int $x): array
    {
        return [
            'rendah' => $this->trap($x, 0, 0, 1000000, self::PENGHASILAN_LOW_MAX),
            'sedang' => $this->tri($x, 1500000, self::PENGHASILAN_MEDIAN, 4500000),
            'tinggi' => $this->trap($x, self::PENGHASILAN_HIGH_MIN, 7000000, PHP_INT_MAX, PHP_INT_MAX),
        ];
    }

    private function mfTanggungan(int $n): array
    {
        return [
            'sedikit' => $this->trap($n, 0, 0, 1, self::TANGGUNGAN_LOW_MAX),
            'sedang'  => $this->tri($n, 1.5, self::TANGGUNGAN_MEDIAN, 4),
            'banyak'  => $this->trap($n, self::TANGGUNGAN_HIGH_MIN, 6, 999, 999),
        ];
    }

    private function mfTempatTinggal(int $v): array
    {
        // 0 = milik, 1 = kontrak, 2 = numpang
        return [
            'milik'   => $this->tri($v, -0.1, 0, 0.5),
            'kontrak' => $this->tri($v, 0.5, 1, 1.5),
            'numpang' => $this->tri($v, 1.5, 2, 2.1),
        ];
    }

    private function mfAset(int $v): array
    {
        // 0=tidak_ada,1=sepeda/motor,2=mobil/emas,3=tanah
        return [
            'sedikit' => $this->tri($v, -0.1, 0, 1.2),
            'sedang'  => $this->tri($v, 1, 2, 3),
            'banyak'  => $this->tri($v, 2, 3, 3.1),
        ];
    }

    private function mfPrioritas(float $p): array
    {
        return [
            'rendah' => $this->tri($p, -0.1, 0.0, 0.5),
            'sedang' => $this->tri($p, 0.25, 0.5, 0.75),
            'tinggi' => $this->tri($p, 0.5, 1.0, 1.1),
        ];
    }

    /* =========================
       MEMBERSHIP FUNCTION OUTPUT (0..100)
       ========================= */
    private function outRendah($z): float { return $this->trap($z, 0, 0, 30, 50); }
    private function outSedang($z): float { return $this->tri($z, 40, 60, 80); }
    private function outTinggi($z): float { return $this->trap($z, 60, 80, 100, 100); }

    /* =========================
       DEFUZZIFIKASI (CENTROID)
       ========================= */
    private function centroid(callable $aggMu, int $a = 0, int $b = 100, int $step = 1): float
    {
        $sumMz = 0.0; $sumM = 0.0;
        for ($z = $a; $z <= $b; $z += $step) {
            $mu = max(0.0, min(1.0, $aggMu($z)));
            $sumMz += $mu * $z;
            $sumM  += $mu;
        }
        return ($sumM == 0.0) ? 0.0 : ($sumMz / $sumM);
    }

    /* =========================
       HELPER FUNCTIONS
       ========================= */
    private function tri($x, $a, $b, $c): float
    {
        if ($x <= $a || $x >= $c) return 0.0;
        if ($x == $b) return 1.0;
        if ($x > $a && $x < $b) return ($x - $a) / ($b - $a);
        return ($c - $x) / ($c - $b);
    }

    private function trap($x, $a, $b, $c, $d): float
    {
        if ($x <= $a || $x >= $d) return 0.0;
        if ($x >= $b && $x <= $c) return 1.0;
        if ($x > $a && $x < $b) return ($x - $a) / ($b - $a);
        return ($d - $x) / ($d - $c);
    }

    /* =========================
       UTIL: Mapping Data
       ========================= */
    private function mapTempatTinggal(string $s): int
    {
        return match (strtolower($s)) {
            'milik'   => 0,
            'kontrak' => 1,
            'numpang' => 2,
            default   => 1,
        };
    }

    private function mapAset(string $s): int
    {
        return match (strtolower($s)) {
            'tidak_ada' => 0,
            'sepeda', 'motor' => 1,
            'mobil', 'emas'   => 2,
            'tanah'           => 3,
            default           => 1,
        };
    }

    private function crispPrioritas($se): float
    {
        $cnt = 0;
        if (!empty($se->pkh))  $cnt++;
        if (!empty($se->dtks)) $cnt++;
        if (!empty($se->sktm)) $cnt++;
        return match ($cnt) {
            0 => 0.0,
            1 => 0.5,
            default => 1.0
        };
    }
}