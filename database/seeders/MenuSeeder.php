<?php

namespace Database\Seeders;

use App\Models\Kantin;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::query()->delete();

        $mie = [
            ['nama' => 'Indomie Goreng', 'harga' => 5000, 'kategori' => 'Makanan', 'emoji' => '🍜'],
            ['nama' => 'Indomie Goreng Cabe Ijo', 'harga' => 5000, 'kategori' => 'Makanan', 'emoji' => '🌶️'],
            ['nama' => 'Indomie Goreng + Telur', 'harga' => 8000, 'kategori' => 'Makanan', 'emoji' => '🍳'],
            ['nama' => 'Mie Sedaap Goreng', 'harga' => 5000, 'kategori' => 'Makanan', 'emoji' => '🍜'],
            ['nama' => 'Mie Sedaap Korean Spicy', 'harga' => 5000, 'kategori' => 'Makanan', 'emoji' => '🌶️'],
            ['nama' => 'Mie Sedaap Goreng + Telur', 'harga' => 8000, 'kategori' => 'Makanan', 'emoji' => '🍳'],
        ];

        $minuman = [
            ['nama' => 'Milo Dino', 'harga' => 8000, 'kategori' => 'Minuman', 'emoji' => '🥤'],
            ['nama' => 'Pop Ice', 'harga' => 4000, 'kategori' => 'Minuman', 'emoji' => '🧋'],
            ['nama' => 'Es Teh Manis', 'harga' => 3000, 'kategori' => 'Minuman', 'emoji' => '🧊'],
            ['nama' => 'Es Jeruk', 'harga' => 4000, 'kategori' => 'Minuman', 'emoji' => '🍊'],
            ['nama' => 'Es Susu', 'harga' => 4000, 'kategori' => 'Minuman', 'emoji' => '🥛'],
            ['nama' => 'Teh Botol', 'harga' => 5000, 'kategori' => 'Minuman', 'emoji' => '🍵'],
            ['nama' => 'Teh Kotak', 'harga' => 4000, 'kategori' => 'Minuman', 'emoji' => '🧃'],
            ['nama' => 'Ultra Milk', 'harga' => 6000, 'kategori' => 'Minuman', 'emoji' => '🐄'],
            ['nama' => 'Susu Beruang', 'harga' => 12000, 'kategori' => 'Minuman', 'emoji' => '🐻'],
            ['nama' => 'Air Mineral Botol', 'harga' => 3000, 'kategori' => 'Minuman', 'emoji' => '💧'],
        ];

        $rotiDanLainnya = [
            ['nama' => 'Roti Bakar', 'harga' => 8000, 'kategori' => 'Snack', 'emoji' => '🍞'],
            ['nama' => 'Sandwich', 'harga' => 7000, 'kategori' => 'Snack', 'emoji' => '🥪'],
            ['nama' => 'Roti Gepeng', 'harga' => 3000, 'kategori' => 'Snack', 'emoji' => '🫓'],
            ['nama' => 'Sosis', 'harga' => 3000, 'kategori' => 'Snack', 'emoji' => '🌭'],
            ['nama' => 'Aneka Permen', 'harga' => 500, 'kategori' => 'Snack', 'emoji' => '🍬'],
        ];

        $menus = [
            'Kantin 1' => [
                ...$mie,
                ...$rotiDanLainnya,
                ['nama' => 'Pisang Coklat Goreng', 'harga' => 4000, 'kategori' => 'Snack', 'emoji' => '🍌'],
                ['nama' => 'Bakwan', 'harga' => 1500, 'kategori' => 'Snack', 'emoji' => '🥟'],
                ...$minuman,
            ],
            'Kantin 2' => [
                ...$mie,
                ['nama' => 'Donat Gula Halus', 'harga' => 5000, 'kategori' => 'Snack', 'emoji' => '🍩'],
                ['nama' => 'Donat Matcha', 'harga' => 7000, 'kategori' => 'Snack', 'emoji' => '🍩'],
                ['nama' => 'Donat Coklat', 'harga' => 7000, 'kategori' => 'Snack', 'emoji' => '🍩'],
                ['nama' => 'Donat Stroberi', 'harga' => 7000, 'kategori' => 'Snack', 'emoji' => '🍩'],
                ['nama' => 'Chiki', 'harga' => 2000, 'kategori' => 'Snack', 'emoji' => '🍿'],
                ['nama' => 'Taro', 'harga' => 2500, 'kategori' => 'Snack', 'emoji' => '🍿'],
                ['nama' => 'Beng-Beng', 'harga' => 2500, 'kategori' => 'Snack', 'emoji' => '🍫'],
                ['nama' => 'Oreo Mini', 'harga' => 3000, 'kategori' => 'Snack', 'emoji' => '🍪'],
                ...$minuman,
            ],
            'Kantin 3' => [
                ...$mie,
                ['nama' => 'Nasi Goreng', 'harga' => 10000, 'kategori' => 'Makanan', 'emoji' => '🍚'],
                ['nama' => 'Nasi Kuning', 'harga' => 10000, 'kategori' => 'Makanan', 'emoji' => '🍛'],
                ['nama' => 'Nasi Putih + Ayam', 'harga' => 12000, 'kategori' => 'Makanan', 'emoji' => '🍗'],
                ...$rotiDanLainnya,
                ['nama' => 'Pisang Coklat Goreng', 'harga' => 4000, 'kategori' => 'Snack', 'emoji' => '🍌'],
                ['nama' => 'Bakwan', 'harga' => 1500, 'kategori' => 'Snack', 'emoji' => '🥟'],
                ['nama' => 'Nugget Goreng', 'harga' => 5000, 'kategori' => 'Snack', 'emoji' => '🍖'],
                ['nama' => 'Sosis Goreng', 'harga' => 4000, 'kategori' => 'Snack', 'emoji' => '🌭'],
                ['nama' => 'Basreng', 'harga' => 3000, 'kategori' => 'Snack', 'emoji' => '🌶️'],
                ...$minuman,
            ],
        ];

        foreach ($menus as $namaKantin => $items) {
            $kantin = Kantin::where('nama', $namaKantin)->firstOrFail();

            Menu::insert(array_map(function (array $item) use ($kantin) {
                return [...$item, 'kantin_id' => $kantin->id];
            }, $items));
        }
    }
}
