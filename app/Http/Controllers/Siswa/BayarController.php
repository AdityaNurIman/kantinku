<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Rating;
use App\Models\SaldoTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BayarController extends Controller
{
    public function qris(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('siswa.menu')->with('error', 'Keranjang masih kosong');
        }

        $menus = Menu::whereIn('id', array_keys($cart))->where('tersedia', true)->get();
        $total = $menus->sum(fn (Menu $m) => $m->harga * ($cart[$m->id] ?? 0));

        if ($menus->isEmpty() || $total <= 0) {
            return redirect()->route('siswa.keranjang')->with('error', 'Menu di keranjang sudah tidak tersedia');
        }

        return view('siswa.qris', [
            'total' => $total,
            'kantin' => $menus->first()->kantin,
            'saldo' => $request->user()->saldo,
        ]);
    }

    public function proses(Request $request)
    {
        $cart = session('cart', []);
        $user = $request->user();

        if (empty($cart)) {
            return redirect()->route('siswa.menu')->with('error', 'Keranjang masih kosong');
        }

        $data = $request->validate([
            'metode' => ['nullable', 'in:qris,saldo,cash'],
            'jadwal_ambil' => ['nullable', 'date_format:H:i'],
        ]);

        $metode = $data['metode'] ?? 'qris';
        $status = $metode === 'cash' ? 'menunggu' : 'diproses';

        $hasil = DB::transaction(function () use ($cart, $user, $data, $metode, $status) {
            $menus = Menu::whereKey(array_keys($cart))->where('tersedia', true)->get();

            if ($menus->isEmpty()) {
                return null;
            }

            $total = 0;
            $baris = [];

            foreach ($menus as $menu) {
                $qty = min((int) ($cart[$menu->id] ?? 0), 99);

                if ($qty < 1) {
                    continue;
                }

                if ($menu->stok !== null && $menu->stok < $qty) {
                    return ['error' => "Stok {$menu->nama} tinggal {$menu->stok} porsi"];
                }

                $baris[] = [$menu, $qty];
                $total += $menu->harga * $qty;
            }

            if ($total <= 0) {
                return null;
            }

            if ($metode === 'saldo' && $user->saldo < $total) {
                return ['error' => 'Saldo kamu tidak cukup, silakan bayar via QRIS'];
            }

            $order = Order::create([
                'kode_ambil' => Order::generateKodeAmbil(),
                'user_id' => $user->id,
                'kantin_id' => $menus->first()->kantin_id,
                'siswa_nama' => $user->nama,
                'siswa_kelas' => $user->kelas,
                'total' => $total,
                'status' => $status,
                'jadwal_ambil' => $data['jadwal_ambil'] ?? null,
                'metode_bayar' => $metode,
            ]);

            foreach ($baris as [$menu, $qty]) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'nama' => $menu->nama,
                    'harga' => $menu->harga,
                    'qty' => $qty,
                ]);

                if ($menu->stok !== null) {
                    $menu->decrement('stok', $qty);
                }
            }

            if ($metode === 'saldo') {
                $user->decrement('saldo', $total);

                SaldoTransaction::create([
                    'user_id' => $user->id,
                    'jenis' => 'potong',
                    'jumlah' => $total,
                    'keterangan' => "Pembayaran pesanan {$order->kode_ambil}",
                ]);
            }

            return $order;
        });

        if (is_array($hasil)) {
            return redirect()->route('siswa.keranjang')->with('error', $hasil['error']);
        }

        if (! $hasil) {
            return redirect()->route('siswa.keranjang')->with('error', 'Menu di keranjang sudah tidak tersedia');
        }

        session()->forget('cart');

        return redirect()->route('siswa.pesanan.sukses', $hasil);
    }

    public function sukses(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('siswa.sukses', ['order' => $order]);
    }

    public function riwayat(Request $request)
    {
        $orders = $request->user()->orders()
            ->with('items')
            ->latest()
            ->get();

        $ratings = Rating::where('user_id', $request->user()->id)
            ->whereIn('order_id', $orders->pluck('id'))
            ->get()
            ->keyBy(fn (Rating $r) => "{$r->order_id}-{$r->menu_id}");

        return view('siswa.pesanan', [
            'orders' => $orders,
            'ratings' => $ratings,
        ]);
    }

    public function beriRating(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_unless($order->status === 'selesai', 403, 'Pesanan belum selesai');

        $data = $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'bintang' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        abort_unless(
            $order->items()->where('menu_id', $data['menu_id'])->exists(),
            403,
            'Menu ini tidak ada di pesanan tersebut'
        );

        Rating::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'order_id' => $order->id,
                'menu_id' => $data['menu_id'],
            ],
            ['bintang' => $data['bintang']]
        );

        return back()->with('sukses', 'Terima kasih atas penilaianmu!');
    }
}
