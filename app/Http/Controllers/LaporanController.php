<?php

namespace App\Http\Controllers;

use App\Exports\FuzzyExport;
use App\Models\FuzzyMamdani;
use Illuminate\Http\Request;
use App\Models\SosialEkonomi;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index() {
        $data = array(
            'title' => "Laporan",
            'menuLaporan' => "active",
            'laporan' => FuzzyMamdani::with('sosial_ekonomi.siswa')->orderBy('status', 'asc')->get(),
        );
        return view('operator.laporan.index', $data);
    }

    public function detail($id_sosial_ekonomi) {
        $data = array(
            'title' => "Detail Dokumen Sosial Ekonomi",
            'menuLaporan' => "active",
            'sosial_ekonomi' => SosialEkonomi::findOrFail($id_sosial_ekonomi),
        );
        return view('operator.laporan.detail', $data);
    }

    public function excel() {
        $filename = now()->format('dmYHis');
        return Excel::download(new FuzzyExport, 'Data_Seleksi_'.$filename.'.xlsx');
    }

    public function viewpdf(){
        $filename = now()->format('dmYHis');
        $fuzzy = FuzzyMamdani::with('sosial_ekonomi.siswa')->get();

        $pdf = Pdf::loadView('operator.laporan.viewpdf', compact('fuzzy'))
                  ->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Data_Seleksi_Beasiswa_'.$filename.'.pdf');
    }
}
