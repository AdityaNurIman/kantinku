<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('status');
        $kantinId = $request->user()->kantin_id;

        $orders = Order::with('items')
            ->where('kantin_id', $kantinId)
            ->when(in_array($filter, ['menunggu', 'diproses', 'siap', 'selesai', 'dibatalkan'], true), fn ($q) => $q->where('status', $filter))
            ->latest()
            ->get();

        $aktif = Order::where('kantin_id', $kantinId)
            ->whereIn('status', ['menunggu', 'diproses', 'siap'])
            ->count();

        return view('penjual.pesanan', [
            'orders' => $orders,
            'filter' => $filter,
            'aktif' => $aktif,
        ]);
    }

    public function cek(Request $request)
    {
        $kantinId = $request->user()->kantin_id;

        return response()->json([
            'aktif' => Order::where('kantin_id', $kantinId)
                ->whereIn('status', ['diproses', 'siap'])
                ->count(),
            'terbaru' => (int) Order::where('kantin_id', $kantinId)->max('id'),
        ]);
    }

    public function setStatus(Request $request, Order $order)
    {
        abort_if($order->kantin_id !== $request->user()->kantin_id, 403, 'Pesanan ini bukan dari kantin Anda');

        $data = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,siap,selesai,dibatalkan'],
        ]);

        $boleh = [
            'menunggu' => ['diproses', 'dibatalkan'],
            'diproses' => ['siap', 'dibatalkan'],
            'siap' => ['selesai'],
        ];

        if (! in_array($data['status'], $boleh[$order->status] ?? [], true)) {
            return back()->with('error', "Status pesanan {$order->kode_ambil} tidak bisa diubah ke itu");
        }

        if ($data['status'] === 'dibatalkan') {
            $order->batalkan();
        } else {
            $order->update(['status' => $data['status']]);
        }

        return back()->with('sukses', 'Status pesanan diperbarui');
    }
}
