@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="header-body">
            <div class="row">
                <div class="col">
                    <div class="card bg-default shadow">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="card h-100 text-center">
                                    <img class="card-img-top mx-auto d-block" style="width: 318px; height: 318px;"
                                        src="{{ $sosial_ekonomi->slip_gaji ? asset('storage/'.$sosial_ekonomi->slip_gaji) : asset('argon/assets/img/smk.png') }}" alt="Card image cap">
                                    <div class="card-body">
                                        <h1 class="card-title">Slip Gaji</h1>
                                        <!-- <p class="card-text">Some quick example text to build on the card title...</p> -->
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card h-100 text-center">
                                    <img class="card-img-top mx-auto d-block" style="width: 318px; height: 318px;"
                                        src="{{ $sosial_ekonomi->fc_kk ? asset('storage/'.$sosial_ekonomi->fc_kk) : asset('argon/assets/img/smk.png') }}" alt="Card image cap">
                                    <div class="card-body">
                                        <h1 class="card-title">Kartu Keluarga</h1>
                                        <!-- <p class="card-text">Some quick example text to build on the card title...</p> -->
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="card h-100 text-center">
                                    <img class="card-img-top mx-auto d-block" style="width: 318px; height: 318px;"
                                        src="{{ $sosial_ekonomi->rumah ? asset('storage/'.$sosial_ekonomi->rumah) : asset('argon/assets/img/smk.png') }}" alt="Card image cap">
                                    <div class="card-body">
                                        <h1 class="card-title">Foto Rumah</h1>
                                        <!-- <p class="card-text">Some quick example text to build on the card title...</p> -->
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="card h-100 text-center">
                                    <img class="card-img-top mx-auto d-block" style="width: 318px; height: 318px;"
                                        src="{{ $sosial_ekonomi->pkh ? asset('storage/'.$sosial_ekonomi->pkh) : asset('argon/assets/img/smk.png') }}" alt="Card image cap">
                                    <div class="card-body">
                                        <h1 class="card-title">Program Keluarga Harapan</h1>
                                        <!-- <p class="card-text">Some quick example text to build on the card title...</p> -->
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card h-100 text-center">
                                    <img class="card-img-top mx-auto d-block" style="width: 318px; height: 318px;"
                                        src="{{ $sosial_ekonomi->dtks ? asset('storage/'.$sosial_ekonomi->dtks) : asset('argon/assets/img/smk.png') }}" alt="Card image cap">
                                    <div class="card-body">
                                        <h1 class="card-title">Data Terpadu Kesejahteraan Sosial</h1>
                                        <!-- <p class="card-text">Some quick example text to build on the card title...</p> -->
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="card h-100 text-center">
                                    <img class="card-img-top mx-auto d-block" style="width: 318px; height: 318px;"
                                        src="{{ $sosial_ekonomi->sktm ? asset('storage/'.$sosial_ekonomi->sktm) : asset('argon/assets/img/smk.png') }}" alt="Card image cap">
                                    <div class="card-body">
                                        <h1 class="card-title">Surat Keterangan Tidak Mampu</h1>
                                        <!-- <p class="card-text">Some quick example text to build on the card title...</p> -->
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('laporan') }}" class="btn btn-secondary mt-4"><i class="ni ni-bold-left mr-2"></i>Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection