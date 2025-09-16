@extends('layouts.app')

@section('content')
      <div class="container-fluid">
        <div class="header-body">
          <!-- Card stats -->
          <div class="row">
            @if (auth()->user()->role =='operator')
            <div class="col-xl-3 col-lg-6">
              <div class="card card-stats mb-4 mb-xl-0">
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h2 class="card-title text-uppercase text-dark mb-0">Operator</h2>
                      <span class="h2 font-weight-bold mb-0">{{ $jumlahOperator }}</span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-danger text-white rounded-circle shadow">
                        <i class="ni ni-badge"></i>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('user') }}" class="btn btn-primary btn-sm mt-3"><i class="ni ni-laptop mr-2"></i> Lihat Data</a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6">
              <div class="card card-stats mb-4 mb-xl-0">
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h2 class="card-title text-uppercase text-dark mb-0">Wali Kelas</h2>
                      <span class="h2 font-weight-bold mb-0">{{ $jumlahWalas }}</span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-warning text-white rounded-circle shadow">
                        <i class="ni ni-circle-08"></i>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('user') }}" class="btn btn-primary btn-sm mt-3"><i class="ni ni-laptop mr-2"></i> Lihat Data</a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6">
              <div class="card card-stats mb-4 mb-xl-0">
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h2 class="card-title text-uppercase text-dark mb-0">Data Siswa</h2>
                      <span class="h2 font-weight-bold mb-0">{{$jumlahSiswa}}</span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                        <i class="ni ni-single-02"></i>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('siswa') }}" class="btn btn-primary btn-sm mt-3"><i class="ni ni-laptop mr-2"></i> Lihat Data</a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6">
              <div class="card card-stats mb-4 mb-xl-0">
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h2 class="card-title text-uppercase text-dark mb-0">Sosial Ekonomi </h2>
                      <span class="h2 font-weight-bold b-0">{{ $jumlahBeasiswa }}</span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-info text-white rounded-circle shadow">
                        <i class="ni ni-money-coins"></i>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('sosial_ekonomi') }}" class="btn btn-primary btn-sm mt-3"><i class="ni ni-laptop mr-2"></i> Lihat Data</a>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-lg-6 mt-3">
              <div class="card card-stats mb-4 mb-xl-0">
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h2 class="card-title text-uppercase text-dark mb-0">Data Beasiswa Layak </h2>
                      <span class="h2 font-weight-bold b-0">{{ $jumlahLayak }}</span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-success text-white rounded-circle shadow">
                        <i class="ni ni-check-bold"></i>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('fuzzy_mamdani') }}" class="btn btn-primary btn-sm mt-3"><i class="ni ni-laptop mr-2"></i> Lihat Data</a>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-lg-6 mt-3">
              <div class="card card-stats mb-4 mb-xl-0">
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h2 class="card-title text-uppercase text-dark mb-0">Data Beasiswa Tidak Layak </h2>
                      <span class="h2 font-weight-bold b-0">{{ $jumlahTidakLayak }}</span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-dark text-white rounded-circle shadow">
                        <i class="ni ni-fat-remove"></i>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('fuzzy_mamdani') }}" class="btn btn-primary btn-sm mt-3"><i class="ni ni-laptop mr-2"></i> Lihat Data</a>
                </div>
              </div>
            </div>
            
            @else
            <div class="col-xl-3 col-lg-6">
              <div class="card card-stats mb-4 mb-xl-0">
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h2 class="card-title text-uppercase text-dark mb-0">Data Siswa</h2>
                      <span class="h2 font-weight-bold mb-0">{{$jumlahSiswa}}</span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                        <i class="ni ni-single-02"></i>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('siswa') }}" class="btn btn-primary btn-sm mt-3"><i class="ni ni-laptop mr-2"></i> Lihat Data</a>
                </div>
              </div>
            </div>

            @endif
          </div>
        </div>
      </div>
    </div>
@endsection