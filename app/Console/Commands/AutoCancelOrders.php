<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class AutoCancelOrders extends Command
{
    protected $signature = 'orders:auto-cancel {--jam=4 : Batas umur pesanan dalam jam}';

    protected $description = 'Membatalkan otomatis pesanan berstatus diproses yang terlalu lama tidak diambil';

    public function handle(): int
    {
        $batas = now()->subHours(max(1, (int) $this->option('jam')));

        $orders = Order::with('items')
            ->where('status', 'diproses')
            ->where('created_at', '<', $batas)
            ->get();

        foreach ($orders as $order) {
            $order->batalkan();
        }

        $this->info("{$orders->count()} pesanan dibatalkan otomatis.");

        return self::SUCCESS;
    }
}
