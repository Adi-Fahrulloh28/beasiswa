<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SosialEkonomiController;
use App\Http\Controllers\FuzzyMamdaniController;

Route::get('/', function () {
    return redirect()->route('login');
});

//login
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');

//logout
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['checkLogin'])->group(function(){
    //dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::middleware('Operator')->group(function () {
        //sosial ekonomi
        Route::get('sosial_ekonomi', [SosialEkonomiController::class, 'index'])->name('sosial_ekonomi');
        Route::get('sosial_ekonomi.kriteria.{id_sosial_ekonomi}', [SosialEkonomiController::class, 'kriteria'])->name('kriteria');
        Route::get('sosial_ekonomi.dokumen.{id_sosial_ekonomi}', [SosialEkonomiController::class, 'dokumen'])->name('dokumen');
        Route::get('sosial_ekonomi.tambah', [SosialEkonomiController::class, 'tambah'])->name('tambahSosial_ekonomi');
        Route::post('sosial_ekonomi.store', [SosialEkonomiController::class, 'store'])->name('simpanSosial_ekonomi');
        Route::get('sosial_ekonomi.edit.{id_sosial_ekonomi}', [SosialEkonomiController::class, 'edit'])->name('editSosial_ekonomi');
        Route::put('sosial_ekonomi.update.{id_sosial_ekonomi}', [SosialEkonomiController::class, 'update'])->name('updateSosial_ekonomi');
        Route::delete('sosial_ekonomi.destroy.{id_sosial_ekonomi}', [SosialEkonomiController::class, 'destroy'])->name('hapusSosial_ekonomi');

        //hasil fuzzy kelayakan
        Route::get('fuzzy_mamdani', [FuzzyMamdaniController::class, 'index'])->name('fuzzy_mamdani');
        Route::get('sosial_ekonomi.proses.{id_sosial_ekonomi}', [FuzzyMamdaniController::class, 'proses'])->name('fuzzy_proses');

        //user
        Route::get('user', [UserController::class, 'index'])->name('user');
        Route::get('user.tambah', [UserController::class, 'tambah'])->name('tambahUser');
        Route::post('user.store', [UserController::class, 'store'])->name('simpanUser');
        Route::get('user.edit.{id}', [UserController::class, 'edit'])->name('editUser');
        Route::post('user.update.{id}', [UserController::class, 'update'])->name('updateUser');
        Route::delete('user.destroy.{id}', [UserController::class, 'destroy'])->name('hapusUser');

        //excel laporan
        Route::get('laporan.excel', [LaporanController::class, 'excel'])->name('fuzzyExcel');
    });

    //siswa
    Route::get('siswa', [SiswaController::class, 'index'])->name('siswa');
    Route::get('siswa.tambah', [SiswaController::class, 'tambah'])->name('tambahSiswa');
    Route::post('siswa.store', [SiswaController::class, 'store'])->name('simpanSiswa');
    Route::get('siswa.edit.{nisn}', [SiswaController::class, 'edit'])->name('editSiswa');
    Route::post('siswa.update.{nisn}', [SiswaController::class, 'update'])->name('updateSiswa');
    Route::delete('siswa.destroy.{nisn}', [SiswaController::class, 'destroy'])->name('hapusSiswa');

    //laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('laporan.detail.{id_sosial_ekonomi}', [LaporanController::class, 'detail'])->name('detail');
    Route::get('laporan.viewpdf', [LaporanController::class, 'viewpdf'])->name('viewpdf');
    
});