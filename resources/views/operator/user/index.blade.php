@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="card-header bg-transparent border-0">
                            <a href="{{ route('tambahUser') }}" class="btn btn-primary"><i class="ni ni-fat-add mr-2"></i>
                                Tambah Data</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-dark table-flush">
                                <thead class="thead-white">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Status Jabatan</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user as $data)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->name }}</td>
                                            <td>{{ $data->email }}</td>
                                            @php
                                            $label = [
                                            'operator' => 'Operator',
                                            'walas' => 'Wali Kelas'
                                            ];
                                            @endphp
                                            <td>
                                                @if ($data->role == 'operator')
                                                    <span class="badge badge-success text-white">
                                                        {{ $label[$data->role] ?? '-' }}
                                                    </span>
                                                @else
                                                    <span class="badge badge-info text-white">
                                                        {{ $label[$data->role] ?? '-' }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-1">
                                                    <a href="{{ route('editUser', $data->id) }}" class="btn btn-warning btn-sm">
                                                        <i class="ni ni-ruler-pencil"></i> </a>
                                                    <form action="{{ route('hapusUser', $data->id) }}" method="post"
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