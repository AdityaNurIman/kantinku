<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('profil', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'password_saat_ini' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', 'string', 'min:6'],
        ], [
            'password_saat_ini.current_password' => 'Password saat ini salah',
            'password.confirmed' => 'Konfirmasi password tidak sama',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        $user->nama = $data['nama'];

        if ($user->isSiswa()) {
            $user->kelas = filled($data['kelas'] ?? null) ? $data['kelas'] : $user->kelas;
        }

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return back()->with('sukses', 'Profil berhasil diperbarui');
    }
}
