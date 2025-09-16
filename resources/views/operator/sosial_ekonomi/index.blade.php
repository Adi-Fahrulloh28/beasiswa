@php
    use App\Models\FuzzyMamdani;
@endphp
@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="card-header bg-transparent border-0">
                            <a href="{{ route('tambahSosial_ekonomi') }}" class="btn btn-primary"><i
                                    class="ni ni-fat-add mr-2"></i>
                                Tambah Data</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-dark table-flush">
                                <thead class="thead-white">
                                    <tr>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Aset</th>
                                        <th>Kriteria Sosial Ekonomi</th>
                                        <th>Dokumen Prioritas</th>
                                        <th>Seleksi</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sosial_ekonomi as $data)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->siswa->nisn }}</td>
                                            <td>{{ $data->siswa->nama }}</td>
                                            <td>{{ $data->siswa->kelas }}</td>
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
                                            <td>{{ $label[$data->aset] ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('kriteria', $data->id_sosial_ekonomi) }}"
                                                    class="btn btn-primary btn-sm">Lihat Kriteria</a>
                                            </td>
                                            <td>
                                                <a href="{{ route('dokumen', $data->id_sosial_ekonomi) }}"
                                                    class="btn btn-primary btn-sm">Lihat Dokumen</a>
                                            </td>
                                            <td>
                                                @php
                                                    $sudahAda = FuzzyMamdani::where('id_sosial_ekonomi', $data->id_sosial_ekonomi)->exists();
                                                @endphp
                                                @if (!$sudahAda)
                                                    <a href="{{ route('fuzzy_proses', $data->id_sosial_ekonomi) }}"
                                                        class="btn btn-primary btn-sm"
                                                        onclick="return confirm('Yakin Akan Memproses Data Beasiswa ?')">Proses</a>
                                                @else
                                                    <span class="btn btn-sm badge bg-success">Sudah Diproses</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    @php
                                                        $sudahAda = FuzzyMamdani::where('id_sosial_ekonomi', $data->id_sosial_ekonomi)->exists();
                                                    @endphp
                                                    @if (!$sudahAda)
                                                        <a href="{{ route('editSosial_ekonomi', $data->id_sosial_ekonomi) }}"
                                                            class="btn btn-warning">
                                                            <i class="ni ni-ruler-pencil"></i></a>
                                                        <form action="{{ route('hapusSosial_ekonomi', $data->id_sosial_ekonomi) }}"
                                                            method="post" onclick="return confirm('Yakin Menghapus Data ini ?')">
                                                            @csrf
                                                            @method('delete')
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="ni ni-fat-delete"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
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