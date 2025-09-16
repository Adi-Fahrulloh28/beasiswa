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
                                        src="{{ asset('storage/'.$sosial_ekonomi->slip_gaji) }}" alt="Card image cap">
                                    <div class="card-body">
                                        <h1 class="card-title">Slip Gaji</h1>
                                        <h3 class="card-text">Jumlah Penghasilan Orang Tua : Rp. {{ number_format($sosial_ekonomi->jml_penghasilan, 0, ',', '.') }}</h3>
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card h-100 text-center">
                                    <img class="card-img-top mx-auto d-block" style="width: 318px; height: 318px;"
                                        src="{{ asset('storage/'.$sosial_ekonomi->fc_kk) }}" alt="Card image cap">
                                    <div class="card-body">
                                        <h1 class="card-title">Fotocopy Kartu Keluarga</h1>
                                        <h3 class="card-text">Jumlah Tanggungan : {{ $sosial_ekonomi->tanggungan }} Orang</h3>
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="card h-100 text-center">
                                    <img class="card-img-top mx-auto d-block" style="width: 318px; height: 318px;"
                                        src="{{ asset('storage/'.$sosial_ekonomi->rumah) }}" alt="Card image cap">
                                    <div class="card-body">
                                        <h1 class="card-title">Foto Rumah</h1>
                                        @php
                                        $label = [
                                            'milik' => 'Milik Sendiri',
                                            'kontrak' => 'Numpang / Kontrak',
                                            'numpang' => 'Tidak Memiliki Rumah'
                                        ];
                                        @endphp
                                        <h3 class="card-text">Status Kepemilikan Rumah : {{ $label[$sosial_ekonomi->tempat_tinggal] ?? '-' }}</h3>
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('sosial_ekonomi') }}" class="btn btn-secondary mt-4"><i class="ni ni-bold-left mr-2"></i>Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection