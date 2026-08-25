<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'kelas',
        'kantin_id',
        'saldo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'saldo' => 'integer',
        ];
    }

    public function saldoTransactions()
    {
        return $this->hasMany(SaldoTransaction::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPenjual(): bool
    {
        return $this->role === 'penjual';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    public function kantin()
    {
        return $this->belongsTo(Kantin::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
