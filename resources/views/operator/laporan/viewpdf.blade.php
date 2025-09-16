<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Seleksi Beasiswa</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header img {
            float: left;
            height: 80px;
        }

        .header .title {
            font-size: 16pt;
            font-weight: bold;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th {
            text-align: center;
            background: #f2f2f2;
        }

        td {
            padding: 5px;
        }

        .section-title {
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 5px;
            font-size: 14pt;
        }

        .foto {
            text-align: center;
        }

        .foto img {
            height: 100px;
            margin: 5px;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header" style="text-align: center; margin-bottom: 20px;">
        <img src="{{ public_path('argon/assets/img/logohed.png') }}"
            style="width: 100%; height: auto; display: block; margin: 0 auto;">
    </div>

    {{-- JUDUL LAPORAN --}}
    <div style="text-align: center; font-size: 14pt; font-weight: bold; margin-top: 10px;">
        LAPORAN HASIL SELEKSI BEASISWA <br>
        <span style="font-size: 12pt;">TAHUN {{ now()->format('Y') }}</span>
    </div>


    {{-- BAGIAN 1: DATA KELAYAKAN --}}
    <div class="section-title">Data Kelayakan Beasiswa</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Nilai Seleksi</th>
                <th>Status</th>
                <th>Tanggal Proses</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fuzzy as $i => $item)
                <tr>
                    <td align="center">{{ $i + 1 }}</td>
                    <td align="center">{{ $item->sosial_ekonomi->siswa->nisn }}</td>
                    <td>{{ $item->sosial_ekonomi->siswa->nama }}</td>
                    <td align="center">{{ $item->sosial_ekonomi->siswa->kelas }}</td>
                    <td align="center">{{ $item->hasil_fuzzy }}</td>
                    <td align="center">{{ strtoupper($item->status) }}</td>
                    <td align="center">{{ $item->tgl_proses }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- BAGIAN 2: DATA SOSIAL EKONOMI --}}
    <div class="section-title">Data Sosial Ekonomi</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Penghasilan</th>
                <th>Tanggungan</th>
                <th>Status Rumah</th>
                <th>Aset</th>
                <th>PKH</th>
                <th>DTKS</th>
                <th>SKTM</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fuzzy as $i => $item)
                <tr>
                    <td align="center">{{ $i + 1 }}</td>
                    <td align="center">{{ $item->sosial_ekonomi->siswa->nisn }}</td>
                    <td>{{ $item->sosial_ekonomi->siswa->nama }}</td>
                    <td>Rp. {{ number_format($item->sosial_ekonomi->jml_penghasilan, 0, ',', '.') }}</td>
                    <td align="center">{{ $item->sosial_ekonomi->tanggungan }}</td>
                    @php
                        $label = [
                            'milik' => 'Milik Sendiri',
                            'kontrak' => 'Numpang / Kontrak',
                            'numpang' => 'Tidak Memiliki Rumah'
                        ];
                    @endphp
                    <td align="center">{{ $label[$item->sosial_ekonomi->tempat_tinggal] }}</td>
                    @php
                        $label = [
                            'motor' => 'Motor',
                            'mobil' => 'Mobil',
                            'emas' => 'Emas',
                            'tanah' => 'Tanah',
                            'sepeda' => 'Sepeda',
                            'tidak_ada' => 'Tidak Memiliki',
                        ];
                    @endphp
                    <td align="center">{{ $label[$item->sosial_ekonomi->aset] }}</td>
                    <td align="center">{{ $item->sosial_ekonomi->pkh ? 'ADA' : 'TIDAK ADA' }}</td>
                    <td align="center">{{ $item->sosial_ekonomi->dtks ? 'ADA' : 'TIDAK ADA' }}</td>
                    <td align="center">{{ $item->sosial_ekonomi->sktm ? 'ADA' : 'TIDAK ADA' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- BAGIAN 3: LAMPIRAN FOTO --}}
    <!-- <div class="section-title">Lampiran Foto Bukti</div>
    @foreach($fuzzy as $i => $item)
        <p><b>{{ $i+1 }}. {{ $item->sosial_ekonomi->siswa->nama }}</b></p>
        <div class="foto">
            @if($item->sosial_ekonomi->slip_gaji)
                <img src="{{ public_path('storage/'.$item->sosial_ekonomi->slip_gaji) }}" alt="Slip Gaji">
            @endif
            @if($item->sosial_ekonomi->fc_kk)
                <img src="{{ public_path('storage/'.$item->sosial_ekonomi->fc_kk) }}" alt="Kartu Keluarga">
            @endif
            @if($item->sosial_ekonomi->rumah)
                <img src="{{ public_path('storage/'.$item->sosial_ekonomi->rumah) }}" alt="Rumah">
            @endif
            @if($item->sosial_ekonomi->pkh)
                <img src="{{ public_path('storage/'.$item->sosial_ekonomi->pkh) }}" alt="PKH">
            @endif
            @if($item->sosial_ekonomi->dtks)
                <img src="{{ public_path('storage/'.$item->sosial_ekonomi->dtks) }}" alt="DTKS">
            @endif
            @if($item->sosial_ekonomi->sktm)
                <img src="{{ public_path('storage/'.$item->sosial_ekonomi->sktm) }}" alt="SKTM">
            @endif
        </div>
    @endforeach -->

</body>

</html>