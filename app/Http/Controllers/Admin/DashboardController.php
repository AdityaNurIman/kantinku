<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $terlaris = collect();

        foreach ($this->penjualanPerMenu() as $nama => $qty) {
            $terlaris->push(['nama' => $nama, 'qty' => $qty]);
        }

        $maxQty = max($terlaris->max('qty'), 1);

        return view('admin.dashboard', [
            'totalPendapatan' => Order::whereNot('status', 'dibatalkan')->sum('total'),
            'pesananHariIni' => Order::whereDate('created_at', today())->count(),
            'pesananAktif' => Order::whereIn('status', ['diproses', 'siap'])->count(),
            'jumlahPengguna' => User::count(),
            'jumlahMenu' => Menu::count(),
            'terlaris' => $terlaris->take(5),
            'maxQty' => $maxQty,
            'kantins' => Kantin::withCount([
                'orders as pesanan_aktif' => fn ($q) => $q->whereIn('status', ['diproses', 'siap']),
                'menus',
            ])
                ->withSum('orders as pendapatan', 'total')
                ->orderBy('id')
                ->get(),
        ]);
    }

    private function penjualanPerMenu()
    {
        return Order::whereNot('status', 'dibatalkan')
            ->with('items')
            ->get()
            ->flatMap(fn (Order $o) => $o->items)
            ->groupBy('nama')
            ->map(fn ($group) => $group->sum('qty'))
            ->sortDesc();
    }
}
