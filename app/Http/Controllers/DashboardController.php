<?php

namespace App\Http\Controllers;

use App\Models\FuzzyMamdani;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\SosialEkonomi;

class DashboardController extends Controller
{
    public function index() {
        $data = array(
            "title" => "Dashboard",
            "menuDashboard" => "active",
            'jumlahOperator' => User::where('role', 'operator')->count(),
            'jumlahWalas' => User::where('role', 'walas')->count(),
            'jumlahSiswa' => Siswa::count(),
            'jumlahBeasiswa' => SosialEkonomi::count(),
            'jumlahLayak' => FuzzyMamdani::where('status', 'layak')->count(),
            'jumlahTidakLayak' => FuzzyMamdani::where('status', 'tidak_layak')->count(),
        );
        return view('dashboard', $data);
    }
}
