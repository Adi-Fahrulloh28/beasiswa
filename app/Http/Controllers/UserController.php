<?php

namespace App\Http\Controllers;

use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {
        $data = array(
            'title' => "Kelola Akun Pengguna",
            'menuUser' => "active",
            'user' => User::orderBy('role', 'asc')->get(),
        );
        return view('operator.user.index', $data);
    }

    public function tambah() {
        $data = array(
            'title' => "Tambah data akun Pengguna",
            'menuUser' => "active",
            // 'user' => User::get(),
        );
        return view('operator.user.tambah', $data);
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'role' => 'required',
            'password' => 'required|confirmed',
        ],[
            'email.unique' => 'Email Sudah Ada',
            'role.required' => 'Jabatan Harus di Pilih',
            'password.confirmed' => 'Konfirmasi Password Tidak Sama',
        ]);

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('user')->with('succes', 'Data Berhasil Ditambahkan');
    }

    public function edit($id) {
        $data = array(
            'title' => "Edit Data Akun Pengguna",
            'menuUser' => "active",
            'user' => User::findOrFail($id),
        );
        return view('operator.user.edit', $data);
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email,'.$id,
            'role' => 'required',
            'password' => 'nullable|confirmed',
        ],[
            'email.unique' => 'Email Sudah Ada',
            'role.required' => 'Jabatan Harus di Pilih',
            'password.confirmed' => 'Konfirmasi Password Tidak Sama',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('user')->with('succes', 'Data Berhasil Di Edit');
    }

    public function destroy($id) {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user')->with('succes', 'Data Berhasil Di Hapus');
    }
}
