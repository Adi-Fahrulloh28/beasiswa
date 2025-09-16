@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="card-header bg-transparent border-0">
                           <h3 class="text-white text-center">Hasil Akhir Penilaian Fuzzy Logic Mamdani</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-dark table-flush">
                                <thead class="thead-white">
                                    <tr>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Nilai Akhir Proses</th>
                                        <th>Status Kelayakan</th>
                                        <th>Tanggal Proses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($fuzzy_mamdani as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data->sosial_ekonomi->nisn }}</td>
                                        <td>{{ $data->sosial_ekonomi->siswa->nama }}</td>
                                        <td>{{ $data->sosial_ekonomi->siswa->kelas }}</td>
                                        <td>{{ $data->hasil_fuzzy }}</td>
                                        @php
                                        $label = [
                                        'tidak_layak' => 'Tidak Layak',
                                        'layak' => 'Layak'
                                        ];
                                        @endphp
                                        <td>{{ $label[$data->status] }}</td>
                                        <td>{{ date('d F Y', strtotime($data->tgl_proses)) }}</td>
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