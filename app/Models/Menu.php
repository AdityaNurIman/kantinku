<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = [
        'nama',
        'harga',
        'kategori',
        'emoji',
        'stok',
        'foto',
        'tersedia',
        'kantin_id',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok' => 'integer',
            'tersedia' => 'boolean',
        ];
    }

    public function kantin()
    {
        return $this->belongsTo(Kantin::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function stokLabel(): string
    {
        return $this->stok === null ? '∞' : (string) $this->stok;
    }
}
