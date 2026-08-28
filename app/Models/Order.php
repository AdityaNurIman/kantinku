<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'kode_ambil',
        'user_id',
        'kantin_id',
        'siswa_nama',
        'siswa_kelas',
        'total',
        'status',
        'jadwal_ambil',
        'metode_bayar',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kantin()
    {
        return $this->belongsTo(Kantin::class);
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'menunggu' => 'Menunggu Kasir',
            'diproses' => 'Diproses',
            'siap' => 'Siap Diambil',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        };
    }

    public static function generateKodeAmbil(): string
    {
        return (string) random_int(1000, 9999);
    }

    public function batalkan(): void
    {
        if ($this->status === 'dibatalkan') {
            return;
        }

        foreach ($this->items as $item) {
            Menu::whereKey($item->menu_id)->increment('stok', $item->qty);
        }

        if ($this->metode_bayar === 'saldo' && $this->user) {
            $this->user->increment('saldo', $this->total);

            SaldoTransaction::create([
                'user_id' => $this->user_id,
                'jenis' => 'refund',
                'jumlah' => $this->total,
                'keterangan' => "Pengembalian pesanan {$this->kode_ambil}",
            ]);
        }

        $this->update(['status' => 'dibatalkan']);
    }
}
