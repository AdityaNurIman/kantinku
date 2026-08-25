<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'menu_id',
        'nama',
        'harga',
        'qty',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'qty' => 'integer',
        ];
    }

    public function getSubtotalAttribute(): int
    {
        return $this->harga * $this->qty;
    }
}
