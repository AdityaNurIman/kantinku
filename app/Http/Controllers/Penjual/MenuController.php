<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        return view('penjual.menu', [
            'menus' => Menu::where('kantin_id', $request->user()->kantin_id)
                ->orderBy('kategori')
                ->orderBy('nama')
                ->get(),
            'kategoriList' => ['Makanan', 'Minuman', 'Snack'],
            'kantin' => $request->user()->kantin,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);

        Menu::create([
            ...collect($validated)->except('foto')->all(),
            'foto' => $this->simpanFoto($request),
            'emoji' => trim((string) $request->input('emoji')) ?: '🍽️',
            'kantin_id' => $request->user()->kantin_id,
        ]);

        return back()->with('sukses', 'Menu baru ditambahkan');
    }

    public function update(Request $request, Menu $menu)
    {
        abort_if($menu->kantin_id !== $request->user()->kantin_id, 403);

        $validated = $this->validasi($request);

        $menu->update([
            ...collect($validated)->except('foto')->all(),
            'emoji' => trim((string) $request->input('emoji')) ?: '🍽️',
        ]);

        if ($request->hasFile('foto')) {
            if ($menu->foto) {
                Storage::disk('public')->delete($menu->foto);
            }

            $menu->update(['foto' => $this->simpanFoto($request)]);
        }

        return back()->with('sukses', 'Menu diperbarui');
    }

    public function toggle(Request $request, Menu $menu)
    {
        abort_if($menu->kantin_id !== $request->user()->kantin_id, 403);

        $menu->update(['tersedia' => ! $menu->tersedia]);

        return back();
    }

    public function destroy(Request $request, Menu $menu)
    {
        abort_if($menu->kantin_id !== $request->user()->kantin_id, 403);

        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }

        $menu->delete();

        return back()->with('sukses', 'Menu dihapus');
    }

    private function simpanFoto(Request $request): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }

        return $request->file('foto')->store('menu', 'public');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:1', 'max:1000000'],
            'kategori' => ['required', 'in:Makanan,Minuman,Snack'],
            'stok' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ], [
            'nama.required' => 'Nama menu wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'harga.min' => 'Harga harus lebih dari 0',
            'foto.image' => 'File harus berupa gambar',
            'foto.max' => 'Ukuran foto maksimal 2 MB',
        ]);
    }
}
