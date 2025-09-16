@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="card-header bg-transparent border-0">
                            <h3 class="text-center text-white">Laporan Hasil Seleksi Beasiswa</h3>
                        </div>

                        @if (auth()->user()->role=='operator')

                        <div class="mb-3 mr-3 d-flex justify-content-end">
                            <a href="{{ route('fuzzyExcel') }}" class="btn btn-success" onclick="return confirm('Unduh Laporan Excel?')">
                                Excel
                            </a>
                            <a href="{{ route('viewpdf') }}" class="btn btn-danger" onclick="return confirm('Cetak dan Unduh Laporan?')">
                                Print
                            </a>
                        </div>

                        @else

                        <div class="mb-3 mr-3 d-flex justify-content-end">
                            <a href="{{ route('viewpdf') }}" class="btn btn-danger" onclick="return confirm('Cetak dan Unduh Laporan?')">
                                Print
                            </a>
                        </div>
                        
                        @endif

                        <div class="table-responsive">
                            <table class="table align-items-center table-dark table-flush">
                                <thead class="thead-white">
                                    <tr>
                                        <th>NISN</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Penghasilan Orang Tua</th>
                                        <th>Tanggungan Orang Tua</th>
                                        <th>Status Rumah</th>
                                        <th>Aset</th>
                                        <th>Dokumen</th>
                                        <th>Kelayakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($laporan as $data)
                                    <tr>
                                        <td>{{ $data->sosial_ekonomi->nisn }}</td>
                                        <td>{{ $data->sosial_ekonomi->siswa->nama }}</td>
                                        <td>{{ $data->sosial_ekonomi->siswa->kelas }}</td>
                                        <td>Rp. {{ number_format($data->sosial_ekonomi->jml_penghasilan, 0, ',', '.') }},00</td>
                                        <td>{{ $data->sosial_ekonomi->tanggungan }} Orang</td>

                                        @php
                                        $labelTT = [
                                        'milik' => 'Milik Sendiri',
                                        'kontrak' => 'Numpang / Kontrak',
                                        'numpang' => 'Tidak Memiliki Rumah',
                                        ];
                                        @endphp
                                        <td>{{ $labelTT[$data->sosial_ekonomi->tempat_tinggal] }}</td>

                                        @php
                                        $labelAset =[
                                        'motor' => 'Motor',
                                        'mobil' => 'Mobil',
                                        'emas' => 'Emas',
                                        'tanah' => 'Tanah',
                                        'sepeda' => 'Sepeda',
                                        'tidak_ada' => 'Tidak Punya'
                                        ];
                                        @endphp
                                        <td>{{ $labelAset[$data->sosial_ekonomi->aset] }}</td>

                                        <td>
                                            <a href="{{ route('detail', $data->id_sosial_ekonomi) }}" class="btn btn-primary btn-sm">Detail</a>
                                        </td>

                                        @php
                                        $labelStatus = [
                                        'layak' => 'Layak',
                                        'tidak_layak' => 'Tidak Layak'
                                        ];
                                        @endphp
                                        <td>{{ $labelStatus[$data->status] }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection