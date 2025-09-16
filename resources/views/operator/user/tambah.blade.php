@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="card-body">
                            <form method="post" action="{{ route('simpanUser') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label text-white">Nama
                                        Lengkap</label>
                                    <input class="form-control text-dark" type="text" name="name" placeholder="Nama Lengkap"
                                        value="{{ old('name') }}" id="example-text-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1" class="text-white">Email</label>
                                    <input type="email" name="email" class="form-control text-dark" id="exampleFormControlInput1"
                                        placeholder="nama@gmail.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <small class="text-white">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlSelect1" class="text-white">Status Jabatan</label>
                                    <select class="form-control text-dark" name="role" id="exampleFormControlSelect1">
                                        <option selected disabled>-- Pilih Jabatan --</option>
                                        <option value="operator">Operator</option>
                                        <option value="walas">Wali Kelas</option>
                                    </select>
                                    @error('role')
                                        <small class="text-white">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="example-password-input"
                                        class="form-control-label text-white">Password</label>
                                    <input class="form-control text-dark" name="password" type="password" id="example-password-input">
                                </div>

                                <div class="form-group">
                                    <label for="example-password-input" class="form-control-label text-white">Konfirmasi Password</label>
                                    <input class="form-control text-dark" name="password_confirmation" type="password" id="example-password-input">
                                    @error('password')
                                        <small class="text-white">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                <a href="{{ route('user') }}" class="btn btn-secondary"><i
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