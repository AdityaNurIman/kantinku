<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    private const KATEGORI = ['Makanan', 'Minuman', 'Snack'];

    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $kantinId = $request->query('kantin');
        $cari = trim((string) $request->query('c', ''));

        $kantins = Kantin::orderBy('id')->get();
        $kantin = $kantinId !== null
            ? $kantins->firstWhere('id', (int) $kantinId)
            : $kantins->first();

        if (! $kantin) {
            abort(404, 'Kantin tidak ditemukan');
        }

        $menus = $kantin->menus()
            ->where('tersedia', true)
            ->when(in_array($kategori, self::KATEGORI, true), fn ($q) => $q->where('kategori', $kategori))
            ->when($cari !== '', fn ($q) => $q->where('nama', 'like', "%{$cari}%"))
            ->withAvg('ratings', 'bintang')
            ->orderBy('nama')
            ->get();

        $cart = session('cart', []);
        $cartQty = array_sum($cart);
        $cartTotal = Menu::whereIn('id', array_keys($cart))->get()->sum(
            fn (Menu $m) => $m->harga * ($cart[$m->id] ?? 0)
        );

        return view('siswa.menu', [
            'kantins' => $kantins,
            'kantinAktif' => $kantin,
            'menus' => $menus,
            'kategoriAktif' => $kategori,
            'kategoriList' => self::KATEGORI,
            'cari' => $cari,
            'cart' => $cart,
            'cartQty' => $cartQty,
            'cartTotal' => $cartTotal,
        ]);
    }

    public function tambah(Request $request, Menu $menu)
    {
        if (! $menu->tersedia) {
            return back()->with('error', 'Menu sedang tidak tersedia');
        }

        $cart = session('cart', []);

        if (! empty($cart)) {
            $kantinLain = Menu::whereIn('id', array_keys($cart))
                ->where('kantin_id', '!=', $menu->kantin_id)
                ->with('kantin')
                ->first();

            if ($kantinLain) {
                return back()->with(
                    'error',
                    "Keranjang berisi menu dari {$kantinLain->kantin->nama}. Kosongkan keranjang dulu untuk memesan dari {$menu->kantin->nama}."
                );
            }
        }

        if ($menu->stok !== null) {
            $sisa = $menu->stok - ($cart[$menu->id] ?? 0);

            if ($sisa < 1) {
                return back()->with('error', "Stok {$menu->nama} tinggal {$menu->stok} porsi");
            }
        }

        $cart[$menu->id] = min(($cart[$menu->id] ?? 0) + 1, 99);
        session(['cart' => $cart]);

        return back()->with('sukses', "{$menu->nama} ditambahkan ke keranjang");
    }

    public function kurangi(Request $request, Menu $menu)
    {
        $cart = session('cart', []);

        if (($cart[$menu->id] ?? 0) <= 1) {
            unset($cart[$menu->id]);
        } else {
            $cart[$menu->id]--;
        }

        session(['cart' => $cart]);

        return back();
    }

    public function hapus(Request $request, Menu $menu)
    {
        $cart = session('cart', []);
        unset($cart[$menu->id]);
        session(['cart' => $cart]);

        return back();
    }

    public function kosongkan()
    {
        session()->forget('cart');

        return back();
    }

    public function keranjang()
    {
        $cart = session('cart', []);
        $menus = Menu::with('kantin')->whereIn('id', array_keys($cart))->get();

        $lines = $menus->map(fn (Menu $m) => [
            'menu' => $m,
            'qty' => $cart[$m->id],
            'subtotal' => $m->harga * $cart[$m->id],
        ]);

        $total = $lines->sum('subtotal');
        $kantin = $menus->first()?->kantin;

        return view('siswa.keranjang', [
            'lines' => $lines,
            'total' => $total,
            'kosong' => $lines->isEmpty(),
            'kantin' => $kantin,
        ]);
    }

    public function ulang(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $cart = session('cart', []);
        $ditambahkan = 0;

        foreach ($order->items as $item) {
            $menu = Menu::find($item->menu_id);

            if (! $menu || ! $menu->tersedia) {
                continue;
            }

            $kantinLain = Menu::whereIn('id', array_keys($cart))
                ->where('kantin_id', '!=', $menu->kantin_id)
                ->first();

            if ($kantinLain) {
                continue;
            }

            $mau = $item->qty;

            if ($menu->stok !== null) {
                $mau = min($mau, $menu->stok - ($cart[$menu->id] ?? 0));
            }

            if ($mau < 1) {
                continue;
            }

            $cart[$menu->id] = min(($cart[$menu->id] ?? 0) + $mau, 99);
            $ditambahkan += $mau;
        }

        session(['cart' => $cart]);

        if ($ditambahkan < 1) {
            return redirect()->route('siswa.menu')->with('error', 'Semua menu di pesanan itu sudah tidak tersedia');
        }

        return redirect()->route('siswa.keranjang')->with('sukses', "{$ditambahkan} item dimasukkan ulang ke keranjang");
    }
}
