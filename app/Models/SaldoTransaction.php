<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaldoTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'jenis',
        'jumlah',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
