<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Models\SosialEkonomi;
use Illuminate\Support\Facades\Storage;

class SosialEkonomiController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => "Data Sosial Ekonomi",
            'menuSosialEkonomiOperator' => "active",
            'sosial_ekonomi' => SosialEkonomi::with('siswa')->get(),
        );
        return view('operator.sosial_ekonomi.index', $data);
    }

    public function kriteria($id_sosial_ekonomi)
    {
        $data = array(
            'title' => "Data Sosial Ekonomi | Kriteria",
            'menuSosialEkonomiOperator' => "active",
            'sosial_ekonomi' => SosialEkonomi::findOrFail($id_sosial_ekonomi),
        );
        return view('operator.sosial_ekonomi.kriteria', $data);
    }

    public function dokumen($id_sosial_ekonomi)
    {
        $data = array(
            'title' => "Data Sosial Ekonomi | Dokumen Prioritas",
            'menuSosialEkonomiOperator' => "active",
            'sosial_ekonomi' => SosialEkonomi::findOrFail($id_sosial_ekonomi),
        );
        return view('operator.sosial_ekonomi.dokumen', $data);
    }

    public function tambah()
    {
        $data = array(
            'title' => "Tambah Data Sosial Ekonomi",
            'menuSosialEkonomiOperator' => "active",
            'sosial_ekonomi' => SosialEkonomi::with('siswa')->get(),
        );
        $siswa = Siswa::all();
        return view('operator.sosial_ekonomi.tambah', $data, compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|exists:siswa,nisn|unique:sosial_ekonomi,nisn',
            'jml_penghasilan' => 'required',
            'slip_gaji' => 'file|mimes:jpg,jpeg,png|max:10240',
            'tanggungan' => 'required',
            'fc_kk' => 'file|mimes:jpg,jpeg,png|max:10240',
            'tempat_tinggal' => 'required',
            'rumah' => 'file|mimes:jpg,jpeg,png|max:10240',
            'aset' => 'required',
            'pkh' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'dtks' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'sktm' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
        ], [
            'nisn.unique' => 'NISN Sudah Terdaftar Seleksi Beasiswa',
        ]);

        $data = $request->only([
            'nisn',
            'jml_penghasilan',
            'tanggungan',
            'tempat_tinggal',
            'aset'
        ]);

        foreach (['slip_gaji', 'fc_kk', 'rumah', 'pkh', 'dtks', 'sktm'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store("uploads/sosial_ekonomi", "public");
            }
        }

        SosialEkonomi::create($data);
        return redirect()->route('sosial_ekonomi')->with('succes', 'Data Berhasil Ditambahkan');
    }

    public function edit($id_sosial_ekonomi)
    {
        $data = array(
            'title' => "Edit Data Sosial Ekonomi",
            'menuSosialEkonomiOperator' => "active",
            'sosial_ekonomi' => SosialEkonomi::findOrFail($id_sosial_ekonomi),
        );
        $siswa = Siswa::all();
        return view('operator.sosial_ekonomi.edit', $data, compact('siswa'));
    }

    public function update(Request $request, $id_sosial_ekonomi)
    {
        $request->validate([
            'nisn' => 'required|exists:siswa,nisn|unique:sosial_ekonomi,nisn,'.$id_sosial_ekonomi.',id_sosial_ekonomi',
            'jml_penghasilan' => 'required',
            'slip_gaji' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'tanggungan' => 'required',
            'fc_kk' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'tempat_tinggal' => 'required',
            'rumah' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'aset' => 'required',
            'pkh' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'dtks' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'sktm' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
        ], [
            'nisn.unique' => 'NISN Sudah Terdaftar Seleksi Beasiswa',
        ]);

        $data = SosialEkonomi::findOrFail($id_sosial_ekonomi);

        $updateData = $request->only([
            'nisn',
            'jml_penghasilan',
            'tanggungan',
            'tempat_tinggal',
            'aset'
        ]);
        foreach (['slip_gaji', 'fc_kk', 'rumah', 'pkh', 'dtks', 'sktm'] as $field) {
            if ($request->hasFile($field)) {
                // Hapus file lama jika ada
                if ($data->$field && Storage::disk('public')->exists($data->$field)) {
                    Storage::disk('public')->delete($data->$field);
                }
                // Simpan file baru
                $updateData[$field] = $request->file($field)->store("uploads/sosial_ekonomi", "public");
            }
        }
        $data->update($updateData);
        return redirect()->route('sosial_ekonomi')->with('succes', 'Data Berhasil Diubah');
    }

    public function destroy($id_sosial_ekonomi)
    {
        $sosial_ekonomi = SosialEkonomi::findOrFail($id_sosial_ekonomi);
        $sosial_ekonomi->delete();

        return redirect()->route('sosial_ekonomi')->with('succes', 'Data Berhasil Di Hapus');
    }
}
