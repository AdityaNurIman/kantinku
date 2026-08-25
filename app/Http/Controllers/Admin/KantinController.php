<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use Illuminate\Http\Request;

class KantinController extends Controller
{
    public function index()
    {
        return view('admin.kantin', [
            'kantins' => Kantin::withCount(['menus', 'penjual', 'orders as pesanan_aktif' => fn ($q) => $q->whereIn('status', ['diproses', 'siap'])])
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:kantins,nama'],
        ], [
            'nama.unique' => 'Nama kantin sudah dipakai',
        ]);

        Kantin::create($data);

        return back()->with('sukses', 'Kantin baru ditambahkan');
    }

    public function update(Request $request, Kantin $kantin)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:kantins,nama,'.$kantin->id],
        ], [
            'nama.unique' => 'Nama kantin sudah dipakai',
        ]);

        $kantin->update($data);

        return back()->with('sukses', 'Kantin diperbarui');
    }

    public function destroy(Request $request, Kantin $kantin)
    {
        if ($kantin->menus()->exists()) {
            return back()->with('error', "Hapus dulu menu di {$kantin->nama}, atau pindahkan penjualnya");
        }

        $kantin->delete();

        return back()->with('sukses', 'Kantin dihapus');
    }
}
