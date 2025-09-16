<ul class="navbar-nav">

    @if (auth()->user()->role == 'operator')
        <li class="nav-item {{ $menuDashboard ?? '' }}">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="ni ni-tv-2 text-primary"></i> Dashboard
            </a>
        </li>
        <li class="nav-item {{ $menuSiswa ?? '' }}">
            <a class="nav-link " href="{{ route('siswa') }}">
                <i class="ni ni-circle-08 text-blue"></i> Data Siswa
            </a>
        </li>
        <li class="nav-item {{ $menuSosialEkonomiOperator ?? '' }}">
            <a class="nav-link " href="{{ route('sosial_ekonomi') }}">
                <i class="ni ni-single-copy-04 text-orange"></i> Sosial Ekonomi
            </a>
        </li>
        <li class="nav-item {{ $menuKelayakan ?? '' }}">
            <a class="nav-link " href="{{ route('fuzzy_mamdani') }}">
                <i class="ni ni-check-bold text-green"></i> Status Kelayakan
            </a>
        </li>
        <li class="nav-item {{ $menuLaporan ?? '' }}">
            <a class="nav-link " href="{{ route('laporan') }}">
                <i class="ni ni-books text-red"></i> Laporan
            </a>
        </li>
        <!-- Divider -->
        <hr class="my-3">
        <!-- Heading -->
        <h6 class="navbar-heading text-muted">Account Page</h6>
        <!-- Navigation -->
        <li class="nav-item {{ $menuUser ?? '' }}">
            <a class="nav-link" href="{{ route('user') }}">
                <i class="ni ni-single-02"></i> Kelola Akun Pengguna
            </a>
        </li>
    @else
        <li class="nav-item {{ $menuDashboard ?? '' }}">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="ni ni-tv-2 text-primary"></i> Dashboard
            </a>
        </li>
        <li class="nav-item {{ $menuSiswa ?? '' }}">
            <a class="nav-link " href="{{ route('siswa') }}">
                <i class="ni ni-circle-08 text-blue"></i> Data Siswa
            </a>
        </li>
        <li class="nav-item {{ $menuLaporan ?? '' }}">
            <a class="nav-link " href="{{ route('laporan') }}">
                <i class="ni ni-books text-red"></i> Laporan
            </a>
        </li>
    @endif
</ul>