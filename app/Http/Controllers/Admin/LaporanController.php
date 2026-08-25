<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->filled('dari')
            ? Carbon::parse($request->input('dari'))->startOfDay()
            : now()->startOfMonth();
        $sampai = $request->filled('sampai')
            ? Carbon::parse($request->input('sampai'))->endOfDay()
            : now()->endOfDay();

        $dasar = fn () => Order::whereBetween('created_at', [$dari, $sampai])
            ->whereNot('status', 'dibatalkan');

        if ($request->boolean('export')) {
            return $this->csv($dasar, $dari, $sampai);
        }

        $total = (int) $dasar()->sum('total');
        $jumlah = (clone $dasar())->count();

        $terlaris = $dasar()
            ->with('items')
            ->get()
            ->flatMap(fn (Order $o) => $o->items)
            ->groupBy('nama')
            ->map(fn ($g) => $g->sum('qty'))
            ->sortDesc()
            ->take(8);

        $maxQty = max($terlaris->max(), 1);

        return view('admin.laporan', [
            'dari' => $dari,
            'sampai' => $sampai,
            'total' => $total,
            'jumlah' => $jumlah,
            'rata' => $jumlah > 0 ? (int) round($total / $jumlah) : 0,
            'perKantin' => Kantin::withCount([
                'orders as pesanan' => fn ($q) => $this->periode($q, $dari, $sampai),
            ])
                ->withSum(['orders as pendapatan' => fn ($q) => $this->periode($q, $dari, $sampai)], 'total')
                ->orderBy('id')
                ->get(),
            'terlaris' => $terlaris,
            'maxQty' => $maxQty,
            'transaksi' => $dasar()->with('kantin')->latest()->limit(50)->get(),
        ]);
    }

    private function periode($query, $dari, $sampai)
    {
        return $query->whereBetween('created_at', [$dari, $sampai])->whereNot('status', 'dibatalkan');
    }

    private function csv($dasar, $dari, $sampai): StreamedResponse
    {
        $nama = 'laporan-kantinku-'.$dari->toDateString().'-'.$sampai->toDateString().'.csv';

        return response()->streamDownload(function () use ($dasar) {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode', 'Tanggal', 'Kantin', 'Siswa', 'Kelas', 'Metode', 'Jadwal Ambil', 'Status', 'Total'], ';');

            $dasar()->with('kantin')->latest()->chunk(200, function ($orders) use ($out) {
                foreach ($orders as $o) {
                    fputcsv($out, [
                        $o->kode_ambil,
                        $o->created_at->format('d/m/Y H:i'),
                        $o->kantin?->nama ?? '-',
                        $o->siswa_nama,
                        $o->siswa_kelas,
                        strtoupper($o->metode_bayar),
                        $o->jadwal_ambil ?? 'Secepatnya',
                        Order::statusLabel($o->status),
                        $o->total,
                    ], ';');
                }
            });

            fclose($out);
        }, $nama, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
