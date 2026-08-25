<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\SaldoTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggunaController extends Controller
{
    public function index()
    {
        return view('admin.pengguna', [
            'users' => User::with('kantin')->orderBy('role')->orderBy('nama')->get(),
            'kantins' => Kantin::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-zA-Z0-9_.]+$/', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:siswa,penjual,admin'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'kantin_id' => ['nullable', 'exists:kantins,id'],
        ], [
            'username.unique' => 'Username sudah digunakan',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        User::create([
            ...collect($data)->except('kantin_id')->all(),
            'kelas' => $data['role'] === 'siswa' ? ($data['kelas'] ?: '-') : '-',
            'kantin_id' => $data['role'] === 'penjual' ? ($data['kantin_id'] ?? null) : null,
        ]);

        return back()->with('sukses', 'Pengguna ditambahkan');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-zA-Z0-9_.]+$/', 'unique:users,username,'.$user->id],
            'role' => ['required', 'in:siswa,penjual,admin'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'kantin_id' => ['nullable', 'exists:kantins,id'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'username.unique' => 'Username sudah digunakan',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        if ($user->id === $request->user()->id) {
            $data['role'] = 'admin';
        }

        $user->nama = $data['nama'];
        $user->username = $data['username'];
        $user->role = $data['role'];
        $user->kelas = $data['role'] === 'siswa' ? ($data['kelas'] ?: '-') : '-';
        $user->kantin_id = $data['role'] === 'penjual' ? ($data['kantin_id'] ?? null) : null;

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return back()->with('sukses', 'Pengguna diperbarui');
    }

    public function topup(Request $request, User $user)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1000', 'max:10000000'],
        ], [
            'jumlah.min' => 'Top-up minimal Rp 1.000',
        ]);

        DB::transaction(function () use ($data, $user) {
            $user->increment('saldo', $data['jumlah']);

            SaldoTransaction::create([
                'user_id' => $user->id,
                'jenis' => 'topup',
                'jumlah' => $data['jumlah'],
                'keterangan' => 'Top-up oleh admin',
            ]);
        });

        return back()->with('sukses', "Saldo {$user->nama} ditambahkan ".number_format($data['jumlah'], 0, ',', '.'));
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa menghapus akun sendiri');

        $user->delete();

        return back()->with('sukses', 'Pengguna dihapus');
    }
}
