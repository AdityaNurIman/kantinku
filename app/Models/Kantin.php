<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kantin extends Model
{
    protected $fillable = ['nama'];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function penjual()
    {
        return $this->hasMany(User::class)->where('role', 'penjual');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
