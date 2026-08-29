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
        [$kantins, $kantin] = $this->ambilKantin($request);

        $cart = session('cart', []);
        $cartTotal = Menu::whereIn('id', array_keys($cart))->get()->sum(
            fn (Menu $m) => $m->harga * ($cart[$m->id] ?? 0)
        );

        return view('siswa.menu', [
            'kantins' => $kantins,
            'kantinAktif' => $kantin,
            'menus' => $this->menusTersaring($request, $kantin),
            'kategoriAktif' => $this->kategoriAktif($request),
            'kategoriList' => self::KATEGORI,
            'cari' => trim((string) $request->query('c', '')),
            'cart' => $cart,
            'cartQty' => array_sum($cart),
            'cartTotal' => $cartTotal,
        ]);
    }

    public function cari(Request $request)
    {
        [, $kantin] = $this->ambilKantin($request);

        return view('siswa.partials.daftar-menu', [
            'kantinAktif' => $kantin,
            'menus' => $this->menusTersaring($request, $kantin),
            'kategoriAktif' => $this->kategoriAktif($request),
            'cari' => trim((string) $request->query('c', '')),
            'cart' => session('cart', []),
        ]);
    }

    private function ambilKantin(Request $request): array
    {
        $kantins = Kantin::orderBy('id')->get();
        $kantinId = $request->query('kantin');
        $kantin = $kantinId !== null
            ? $kantins->firstWhere('id', (int) $kantinId)
            : $kantins->first();

        if (! $kantin) {
            abort(404, 'Kantin tidak ditemukan');
        }

        return [$kantins, $kantin];
    }

    private function kategoriAktif(Request $request): ?string
    {
        $kategori = $request->query('kategori');

        return in_array($kategori, self::KATEGORI, true) ? $kategori : null;
    }

    private function menusTersaring(Request $request, Kantin $kantin)
    {
        $cari = trim((string) $request->query('c', ''));

        return $kantin->menus()
            ->where('tersedia', true)
            ->when($this->kategoriAktif($request), fn ($q, $kategori) => $q->where('kategori', $kategori))
            ->when($cari !== '', fn ($q) => $q->where('nama', 'like', "%{$cari}%"))
            ->withAvg('ratings', 'bintang')
            ->orderBy('nama')
            ->get();
    }

    public function tambah(Request $request, Menu $menu)
    {
        if (! $menu->tersedia) {
            return $this->ajaxError($request, 'Menu sedang tidak tersedia');
        }

        $cart = session('cart', []);

        if (! empty($cart)) {
            $kantinLain = Menu::whereIn('id', array_keys($cart))
                ->where('kantin_id', '!=', $menu->kantin_id)
                ->with('kantin')
                ->first();

            if ($kantinLain) {
                return $this->ajaxError(
                    $request,
                    "Keranjang berisi menu dari {$kantinLain->kantin->nama}. Kosongkan keranjang dulu untuk memesan dari {$menu->kantin->nama}."
                );
            }
        }

        if ($menu->stok !== null) {
            $sisa = $menu->stok - ($cart[$menu->id] ?? 0);

            if ($sisa < 1) {
                return $this->ajaxError($request, "Stok {$menu->nama} tinggal {$menu->stok} porsi");
            }
        }

        $cart[$menu->id] = min(($cart[$menu->id] ?? 0) + 1, 99);
        session(['cart' => $cart]);

        if ($request->ajax() || $request->wantsJson()) {
            return $this->jsonCart($cart, $menu);
        }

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

        if ($request->ajax() || $request->wantsJson()) {
            return $this->jsonCart($cart, $menu);
        }

        return back();
    }

    public function hapus(Request $request, Menu $menu)
    {
        $cart = session('cart', []);
        unset($cart[$menu->id]);
        session(['cart' => $cart]);

        if ($request->ajax() || $request->wantsJson()) {
            return $this->jsonCart($cart, $menu);
        }

        return back();
    }

    public function kosongkan(Request $request)
    {
        session()->forget('cart');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true, 'cartCount' => 0, 'empty' => true, 'total' => rupiah(0)]);
        }

        return back();
    }

    private function jsonCart(array $cart, Menu $menu): \Illuminate\Http\JsonResponse
    {
        $qty = $cart[$menu->id] ?? 0;
        $subtotal = $qty * $menu->harga;
        $total = Menu::whereIn('id', array_keys($cart))->get()->sum(
            fn (Menu $m) => $m->harga * ($cart[$m->id] ?? 0)
        );

        return response()->json([
            'ok' => true,
            'menu_id' => $menu->id,
            'qty' => $qty,
            'subtotal' => rupiah($subtotal),
            'total' => rupiah($total),
            'cartCount' => array_sum($cart),
            'empty' => array_sum($cart) === 0,
        ]);
    }

    private function ajaxError(Request $request, string $msg)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => false, 'msg' => $msg], 422);
        }

        return back()->with('error', $msg);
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
