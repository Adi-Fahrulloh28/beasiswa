@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="card-body">
                            <form method="post" action="{{ route('simpanSiswa') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label text-white">NISN</label>
                                    <input class="form-control text-dark" type="number" name="nisn" placeholder="NISN"
                                        value="{{ old('nisn') }}" id="example-text-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label text-white">Nama
                                        Lengkap</label>
                                    <input class="form-control text-dark" type="text" name="nama" placeholder="Nama Lengkap"
                                        value="{{ old('nama') }}" id="example-text-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label text-white">Kelas</label>
                                    <input class="form-control text-dark" type="text" name="kelas" placeholder="Kelas"
                                        value="{{ old('kelas') }}" id="example-text-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label text-white">Tanggal Lahir</label>
                                    <input class="form-control text-dark" type="date" name="tgl_lahir" placeholder="Tanggal Lahir"
                                        value="{{ old('tgl_lahir') }}" id="example-text-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label text-white">Nama Ayah</label>
                                    <input class="form-control text-dark" type="text" name="nama_ayah" placeholder="Nama Ayah"
                                        value="{{ old('nama_ayah') }}" id="example-text-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label text-white">Nama Ibu</label>
                                    <input class="form-control text-dark" type="text" name="nama_ibu" placeholder="Nama Ibu"
                                        value="{{ old('nama_ibu') }}" id="example-text-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label text-white">Alamat Lengkap</label>
                                    <input class="form-control text-dark" type="textarea" name="alamat" placeholder="Alamat Lengkap"
                                        value="{{ old('alamat') }}" id="example-text-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label text-white">No Handphone</label>
                                    <input class="form-control text-dark" type="number" name="no_hp" placeholder="No Handphone"
                                        value="{{ old('no_hp') }}" id="example-text-input" required>
                                </div>

                                <a href="{{ route('siswa') }}" class="btn btn-secondary"><i
                                        class="ni ni-bold-left mr-2"></i>Kembali</a>
                                <button class="btn btn-primary" type="submit"><i class="ni ni-send mr-2"></i>
                                    Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection