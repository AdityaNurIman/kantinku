<?php

namespace Database\Seeders;

use App\Models\Kantin;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Kantin::exists() || User::exists()) {
            return;
        }

        $kantin1 = Kantin::create(['nama' => 'Kantin 1']);
        $kantin2 = Kantin::create(['nama' => 'Kantin 2']);
        $kantin3 = Kantin::create(['nama' => 'Kantin 3']);

        User::create(['nama' => 'Administrator', 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin', 'kelas' => '-']);
        User::create(['nama' => 'Bu Sari', 'username' => 'kantin', 'password' => 'kantin123', 'role' => 'penjual', 'kelas' => '-', 'kantin_id' => $kantin1->id]);
        User::create(['nama' => 'Pak Joko', 'username' => 'kantin2', 'password' => 'kantin123', 'role' => 'penjual', 'kelas' => '-', 'kantin_id' => $kantin2->id]);
        User::create(['nama' => 'Bu Rina', 'username' => 'kantin3', 'password' => 'kantin123', 'role' => 'penjual', 'kelas' => '-', 'kantin_id' => $kantin3->id]);
        User::create(['nama' => 'Budi Pratama', 'username' => 'budi', 'password' => 'budi123', 'role' => 'siswa', 'kelas' => 'XII IPA 1', 'saldo' => 50000]);

        $this->call(MenuSeeder::class);
    }
}
