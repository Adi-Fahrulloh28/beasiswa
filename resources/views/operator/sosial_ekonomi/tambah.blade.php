@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="card-body">
                            <form method="post" action="{{ route('simpanSosial_ekonomi') }}" enctype="multipart/form-data">
                                @csrf
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1" class="form-control-label text-white">NISN</label>
                                        <select class="form-control text-dark" id="exampleFormControlSelect1" name="nisn">
                                            <option selected disabled>-- Pilih Siswa --</option>
                                            @foreach ($siswa as $data)
                                            <option value="{{ $data->nisn }}">{{ $data->nama }} ({{ $data->nisn }})</option>
                                            @endforeach
                                        </select>
                                        @error('nisn')
                                        <small class="text-white">
                                            {{ $message }}
                                        </small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label text-white">Jumlah Penghasilan Orang Tua</label>
                                        <input class="form-control text-dark" type="number" name="jml_penghasilan" placeholder="Jumlah Penghasilan Orang Tua"
                                            value="{{ old('jml_penghasilan') }}" id="example-text-input" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="formFile" class="form-label text-white">Slip Gaji</label>
                                        <br><small class="text-white">File Berbentuk JPG, JPEG, PNG || Maksimal 10 MB</small>
                                        <input class="form-control text-dark" name="slip_gaji" type="file" id="formFile">
                                    </div>
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label text-white">Jumlah Tanggungan Keluarga</label>
                                        <input class="form-control text-dark" type="number" name="tanggungan" placeholder="Jumlah Tanggungan Keluarga"
                                            value="{{ old('tanggungan') }}" id="example-text-input" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="formFile" class="form-label text-white">Fc Kartu Keluarga</label>
                                        <br><small class="text-white">File Berbentuk JPG, JPEG, PNG || Maksimal 10 MB</small>
                                        <input class="form-control text-dark" name="fc_kk" type="file" id="formFile">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1" class="form-control-label text-white">Kepemilikan Rumah Orang Tua</label>
                                        <select class="form-control text-dark" name="tempat_tinggal" id="exampleFormControlSelect1">
                                            <option selected disabled>-- Pilih Kategori --</option>
                                            <option value="milik">Milik Sendiri</option>
                                            <option value="kontrak">Numpang / Kontrak</option>
                                            <option value="numpang">Tidak Memiliki Rumah</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="formFile" class="form-label text-white">Foto Rumah</label>
                                        <br><small class="text-white">File Berbentuk JPG, JPEG, PNG || Maksimal 10 MB</small>
                                        <input class="form-control text-dark" name="rumah" type="file" id="formFile">
                                    </div>

                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1" class="form-control-label text-white">Aset Kepemilikan</label>
                                        <select class="form-control text-dark" name="aset" id="exampleFormControlSelect1">
                                            <option selected disabled>-- Pilih Aset --</option>
                                            <option value="motor">Motor</option>
                                            <option value="mobil">Mobil</option>
                                            <option value="emas">Emas</option>
                                            <option value="tanah">Tanah</option>
                                            <option value="sepeda">Sepeda</option>
                                            <option value="tidak_ada">Tidak Memiliki</option>
                                        </select>
                                    </div>

                                    <hr class="bg-white">
                                    <h1 class="text-white">Dokumen Prioritas</h1>
                                    <div class="form-group">
                                        <label for="formFile" class="form-label text-white">Bukti PKH</label>
                                        <br><small class="text-white">File Berbentuk JPG, JPEG, PNG || Maksimal 10 MB</small>
                                        <input class="form-control text-dark" name="pkh" type="file" id="formFile">
                                    </div>

                                    <div class="form-group">
                                        <label for="formFile" class="form-label text-white">Bukti DTKS</label>
                                        <br><small class="text-white">File Berbentuk JPG, JPEG, PNG || Maksimal 10 MB</small>
                                        <input class="form-control text-dark" name="dtks" type="file" id="formFile">
                                    </div>

                                    <div class="form-group">
                                        <label for="formFile" class="form-label text-white">Bukti SKTM</label>
                                        <br><small class="text-white">File Berbentuk JPG, JPEG, PNG || Maksimal 10 MB</small>
                                        <input class="form-control text-dark" name="sktm" type="file" id="formFile">
                                    </div>

                                    <a href="{{ route('sosial_ekonomi') }}" class="btn btn-secondary"><i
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