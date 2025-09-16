<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index() {
        $data = array(
            'title' => "Data Siswa",
            'menuSiswa' => "active",
            'siswa' => Siswa::get(),
        );
        return view('operator.siswa.index', $data);
    }

    public function tambah(){
        $data = array(
            'title' => "Tambah Data Siswa",
            'menuSiswa' => "active",
            // 'siswa' => Siswa::orderBy('created_at', 'desc')->get(),
        );
        return view('operator.siswa.tambah', $data);
    }

    public function store(Request $request) {
        $request->validate([
            'nisn' => 'required',
            'nama' => 'required',
            'kelas' => 'required',
            'tgl_lahir' => 'required|date',
            'nama_ayah' => 'required',
            'nama_ibu' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        Siswa::create($request->all());
        return redirect()->route('siswa')->with('succes', 'Data Berhasil Ditambahkan');
    }

    public function edit($nisn) {
        $data = array(
            'title' => "Edit Data Siswa",
            'menuSiswa' => "active",
            'siswa' => Siswa::findOrFail($nisn),
        );
        return view('operator.siswa.edit', $data);
    }

    public function update(Request $request, $nisn) {
        $request->validate([
            'nisn' => 'required',
            'nama' => 'required',
            'kelas' => 'required',
            'tgl_lahir' => 'required|date',
            'nama_ayah' => 'required',
            'nama_ibu' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        $siswa = Siswa::findOrFail($nisn);
        $siswa->update($request->all());
        return redirect()->route('siswa')->with('succes', 'Data Berhasil Di Edit');
    }

    public function destroy($nisn) {
        $siswa = Siswa::findOrFail($nisn);
        $siswa->delete();

        return redirect()->route('siswa')->with('succes', 'Data Berhasil Di Hapus');
    }
}
