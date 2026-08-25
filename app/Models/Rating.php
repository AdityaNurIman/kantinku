<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'user_id',
        'menu_id',
        'order_id',
        'bintang',
    ];

    protected function casts(): array
    {
        return [
            'bintang' => 'integer',
        ];
    }
}
