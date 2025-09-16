@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="card-body">
                            <form method="post" action="{{ route('updateSosial_ekonomi', $sosial_ekonomi->id_sosial_ekonomi) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1" class="form-control-label text-white">NISN</label>
                                        <select class="form-control text-dark" id="exampleFormControlSelect1" name="nisn" disabled>
                                            <option disabled>-- Pilih Siswa --</option>
                                            @foreach ($siswa as $data)
                                            <option value="{{ $data->nisn }}"
                                                {{ $data->nisn == $sosial_ekonomi->nisn ? 'selected' : '' }}>
                                                {{ $data->nama }} ({{ $data->nisn }})
                                            </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="nisn" value="{{ $sosial_ekonomi->nisn }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label text-white">Jumlah Penghasilan Orang Tua</label>
                                        <input class="form-control text-dark" type="number" name="jml_penghasilan" placeholder="Jumlah Penghasilan Orang Tua"
                                            value="{{ $sosial_ekonomi->jml_penghasilan }}" id="example-text-input" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="formFile" class="form-label text-white">Slip Gaji</label>
                                        <br><small class="text-white">File Berbentuk JPG, JPEG, PNG || Maksimal 10 MB</small>
                                        <input class="form-control text-dark" name="slip_gaji" type="file" id="formFile">
                                    </div>
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label text-white">Jumlah Tanggungan Keluarga</label>
                                        <input class="form-control text-dark" type="number" name="tanggungan" placeholder="Jumlah Tanggungan Keluarga"
                                            value="{{ $sosial_ekonomi->tanggungan }}" id="example-text-input" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="formFile" class="form-label text-white">Fc Kartu Keluarga</label>
                                        <br><small class="text-white">File Berbentuk JPG, JPEG, PNG || Maksimal 10 MB</small>
                                        <input class="form-control text-dark" name="fc_kk" type="file" id="formFile">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1" class="form-control-label text-white">Kepemilikan Rumah Orang Tua</label>
                                        <select class="form-control text-dark" name="tempat_tinggal" id="exampleFormControlSelect1">
                                            <option disabled>-- Pilih Kategori --</option>
                                            <option value="milik" {{ $sosial_ekonomi->tempat_tinggal == 'milik' ? 'selected' : '' }}>Milik Sendiri</option>
                                            <option value="kontrak" {{ $sosial_ekonomi->tempat_tinggal == 'kontrak' ? 'selected' : '' }}>Numpang / Kontrak</option>
                                            <option value="numpang" {{ $sosial_ekonomi->tempat_tinggal == 'numpang' ? 'selected' : '' }}>Tidak Memiliki Rumah</option>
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
                                            <option disabled>-- Pilih Aset --</option>
                                            <option value="motor" {{ $sosial_ekonomi->aset == 'motor' ? 'selected' : '' }}>Motor</option>
                                            <option value="mobil" {{ $sosial_ekonomi->aset == 'mobil' ? 'selected' : '' }}>Mobil</option>
                                            <option value="emas" {{ $sosial_ekonomi->aset == 'emas' ? 'selected' : '' }}>Emas</option>
                                            <option value="tanah" {{ $sosial_ekonomi->aset == 'tanah' ? 'selected' : '' }}>Tanah</option>
                                            <option value="sepeda" {{ $sosial_ekonomi->aset == 'sepeda' ? 'selected' : '' }}>Sepeda</option>
                                            <option value="tidak_ada" {{ $sosial_ekonomi->aset == 'tidak_punya' ? 'selected' : '' }}>Tidak Punya</option>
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