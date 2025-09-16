@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="card-header bg-transparent border-0">
                            <a href="{{ route('tambahSiswa') }}" class="btn btn-primary"><i class="ni ni-fat-add mr-2"></i>
                                Tambah Data</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-dark table-flush">
                                <thead class="thead-white">
                                    <tr>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Nama Ayah</th>
                                        <th>Nama Ibu</th>
                                        <th>Alamat</th>
                                        <th>No HP</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($siswa as $data)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->nisn }}</td>
                                            <td>{{ $data->nama }}</td>
                                            <td>{{ $data->kelas }}</td>
                                            <td>{{ date('d F Y', strtotime($data->tgl_lahir)) }}</td>
                                            <td>{{ $data->nama_ayah }}</td>
                                            <td>{{ $data->nama_ibu }}</td>
                                            <td>{{ $data->alamat }}</td>
                                            <td>{{ $data->no_hp }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-1">
                                                    <a href="{{ route('editSiswa', $data->nisn) }}" class="btn btn-warning btn-sm">
                                                        <i class="ni ni-ruler-pencil"></i> </a>
                                                    <form action="{{ route('hapusSiswa', $data->nisn) }}" method="post"
                                                        onclick="return confirm('Yakin Menghapus Data ini ?')">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="ni ni-fat-delete"></i>
                                                        </button>
                                                    </form>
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