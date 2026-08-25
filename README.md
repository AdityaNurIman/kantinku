# KantinKu 🍜

Aplikasi pemesanan makanan kantin **SMK Airlangga Balikpapan** — dibangun dengan **Laravel 12 + Blade** (monolith, tanpa build step).

## ✨ Fitur

### 🔑 Umum
- Register & login (role otomatis: siswa)
- Halaman profil: edit data diri & ganti password
- **Asisten AI** (`/asisten`): chatbot rekomendasi menu berbasis Gemini API

### 🎓 Siswa
- Daftar menu per kantin dengan filter kategori (Makanan / Minuman / Snack) + pencarian
- Keranjang belanja — satu kantin per pesanan
- Pembayaran **QRIS simulasi** (QR code dirender server-side) atau saldo
- Kode pengambilan 4 digit + jadwal ambil
- Riwayat pesanan, **pesan lagi**, dan **rating bintang** per menu

### 🧑‍🍳 Penjual
- Papan pesanan kantin masing-masing: `diproses → siap → selesai`, bisa dibatalkan (stok & saldo siswa otomatis dikembalikan)
- Cek/verifikasi kode pengambilan
- Kelola menu kantin sendiri: tambah, edit, hapus, toggle ketersediaan, atur stok & foto

### 👨‍💼 Admin
- Dashboard ringkasan global & per kantin
- Laporan penjualan & menu terlaris
- Kelola pengguna (semua role) + **top-up saldo** siswa
- Kelola kantin (tambah/ubah/hapus)

## 🍽️ Menu Demo (via seeder)

| Kantin | Isi Menu |
|--------|----------|
| **Kantin 1** | Aneka mie goreng Indomie & Mie Sedaap Rp5.000 (+telur Rp8.000) • gorengan (pisang coklat, bakwan) • roti bakar • sandwich • roti gepeng • sosis • aneka permen • Milo Dino, Pop Ice, aneka es • Teh Botol, Susu Beruang, Teh Kotak, Ultra Milk, Air Mineral |
| **Kantin 2** | Mie goreng & minuman sama seperti Kantin 1 • snack: **donat gula halus/matcha/coklat/stroberi** • snack kemasan plastik (Chiki, Taro, Beng-Beng, Oreo Mini) |
| **Kantin 3** | Mie goreng & minuman sama • tambahan: **nasi goreng, nasi kuning, nasi putih + ayam** • snack + **nugget, sosis goreng, basreng** |

Total ±76 menu. Data lengkap ada di `database/seeders/MenuSeeder.php`.

## 🚀 Menjalankan

> Butuh PHP ≥ 8.2 + Composer.

```bash
git clone https://github.com/<USERNAME>/kantinku.git
cd kantinku
composer install

# salin konfigurasi
copy .env.example .env        # Linux/Mac: cp .env.example .env
php artisan key:generate

# database SQLite dibuat otomatis saat migrate
php artisan migrate:fresh --seed

php artisan serve
```

Buka **http://127.0.0.1:8000**

Opsional: isi `GEMINI_API_KEY` di `.env` untuk mengaktifkan fitur Asisten AI.

## 👤 Akun Demo

| Peran   | Username | Password   | Kantin   |
|---------|----------|------------|----------|
| Admin   | `admin`  | `admin123` | —        |
| Penjual | `kantin` | `kantin123`| Kantin 1 |
| Penjual | `kantin2`| `kantin123`| Kantin 2 |
| Penjual | `kantin3`| `kantin123`| Kantin 3 |
| Siswa   | `budi`   | `budi123`  | — (saldo Rp50.000) |

## 🗂️ Struktur Penting

```
app/
├── Http/Controllers/
│   ├── AuthController.php          # login, register, logout
│   ├── ChatController.php          # asisten AI (Gemini)
│   ├── ProfilController.php
│   ├── Admin/                      # dashboard, laporan, pengguna, kantin
│   ├── Penjual/                    # papan pesanan, kelola menu
│   └── Siswa/                      # menu, keranjang, bayar, riwayat
└── Models/                         # User, Kantin, Menu, Order, OrderItem, Rating, SaldoTransaction
database/seeders/
├── DatabaseSeeder.php              # akun demo + 3 kantin
└── MenuSeeder.php                  # ±76 menu untuk semua kantin
routes/web.php                      # semua route + middleware role
```

## 🛠️ Teknologi

- **Laravel 12** — Blade monolith, CSS inline (tanpa npm/build step)
- **SQLite** — file `database/database.sqlite`, dibuat otomatis
- **bacon/bacon-qr-code** — render QRIS sebagai SVG di sisi server
- **PHPUnit** — test feature: `php artisan test`
