# KantinKu 🍜

Aplikasi pemesanan makanan kantin **SMK Airlangga Balikpapan** — dibangun dengan **Laravel 12 + Blade** (monolith, tanpa build step).

## 🌐 Demo Live

### Opsi 1 — Test langsung di browser (GitHub Codespaces) ✅ 100% gratis

[![Open in Codespaces](https://github.com/codespaces/badge.svg)](https://codespaces.new/AdityaNurIman/kantinku)

Klik badge di atas (butuh akun GitHub gratis) → Codespace dibuat otomatis:
dependency ter-install, database di-seed, dan app jalan sendiri di browsermu —
**tanpa clone repo, tanpa install PHP, tanpa kartu kredit**. Tunggu ±2–3 menit
sampai tab app terbuka sendiri, lalu login pakai akun demo di bawah.

### Opsi 2 — URL demo live (Zeabur)

Coba aplikasinya langsung tanpa install apa pun:

> **URL demo:** _https://kantinku.zeabur.app_ <!-- TODO: ganti dengan URL asli setelah deploy -->

| Akun demo | Username | Password |
|-----------|----------|----------|
| Siswa | `budi` | `budi123` |
| Penjual Kantin 1 | `kantin` | `kantin123` |
| Admin | `admin` | `admin123` |

> ⚠️ Catatan free plan Zeabur: service "tidur" setelah beberapa waktu tanpa pengunjung —
> request pertama bisa lebih lambat beberapa detik (cold start), dan data demo kembali
> ke kondisi awal setiap server restart. Panduan lengkap: [Deploy](#-deploy-gratis-zeabur).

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

## 🖼️ Tangkapan Layar

| | |
|---|---|
| ![Halaman login](docs/screenshots/01-login.png) | ![Daftar menu siswa](docs/screenshots/02-siswa-menu.png) |
| *Halaman login* | *Daftar menu per kantin + filter kategori* |
| ![Keranjang](docs/screenshots/03-siswa-keranjang.png) | ![Pembayaran QRIS](docs/screenshots/04-siswa-qris.png) |
| *Keranjang belanja (1 kantin per pesanan)* | *Halaman pembayaran QRIS / saldo* |
| ![Pesanan sukses](docs/screenshots/05-pesanan-sukses.png) | ![Papan pesanan penjual](docs/screenshots/06-penjual-pesanan.png) |
| *Sukses bayar + kode pengambilan 4 digit* | *Papan pesanan penjual (realtime)* |
| ![Dashboard admin](docs/screenshots/07-admin-dashboard.png) | |
| *Dashboard ringkasan admin* | |

## 💰 Pembayaran

> ⚠️ **Pembayaran QRIS di aplikasi ini adalah SIMULASI — tidak ada uang nyata yang berpindah.**

| Metode | Cara kerja | Status |
|--------|-----------|--------|
| **QRIS** | QR code statis dirender server-side (`bacon/bacon-qr-code`). Setelah tombol bayar diklik, pesanan langsung dibuat dan dianggap **lunas** tanpa verifikasi uang masuk. | Simulasi |
| **Saldo** | Dompet internal. Uang dikelola secara manual: admin melakukan top-up setelah menerima uang tunai/transfer dari siswa. Saldo dipotong otomatis saat pesanan dibuat (dalam satu DB transaction), dan dikembalikan jika pesanan dibatalkan. | Berfungsi penuh (internal) |

Agar QRIS menjadi pembayaran sungguhan, diperlukan integrasi **payment gateway**
(Midtrans / Xendit / Tripay / Duitku): generate QR dinamis per transaksi +
webhook untuk verifikasi status pembayaran sebelum pesanan diproses.

## 🔄 Alur Pesanan

```
Siswa pilih menu → keranjang (1 kantin) → bayar (QRIS/saldo)
     → status: diproses → siap → selesai
                                  ↘ dibatalkan (stok & saldo otomatis dikembalikan)
Pesanan selesai → siswa bisa memberi rating bintang per menu
```

- Kode pengambilan 4 digit diverifikasi penjual lewat menu "Cek kode"
- Jadwal ambil opsional (format `HH:MM`)
- Stok berkurang otomatis saat checkout; menu dengan stok habis tidak bisa dipesan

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

Opsional: isi `GEMINI_API_KEY` di `.env` untuk mengaktifkan fitur Asisten AI
(model bisa diatur lewat `GEMINI_MODEL`, default `gemini-3.6-flash`).

## ☁️ Deploy Gratis (Zeabur)

Repo ini sudah siap deploy: ada `Dockerfile` (PHP 8.2 + Apache) dan `start.sh`
(migrasi + seed otomatis saat server start). Platform utama: **Zeabur** —
free plan **tanpa kartu kredit**, ada region Singapore yang dekat dengan Indonesia.

**Langkah deploy (±5 menit):**

1. Buka [zeabur.com](https://zeabur.com) → **Sign Up** pakai akun GitHub (tanpa kartu)
2. **Create Project** → pilih region **Singapore (SG)**
3. **Add Service** → **Git** → pilih repo `kantinku` ini
4. Zeabur otomatis mendeteksi `Dockerfile` → klik **Deploy**
5. Tunggu build ±3–5 menit → URL publik muncul (mis. `https://kantinku.zeabur.app`)
6. (Opsional) tab **Variables** → tambahkan `GEMINI_API_KEY` untuk mengaktifkan Asisten AI

**Catatan penting free plan:**

- Service tidur setelah beberapa waktu tanpa pengunjung → request pertama lambat
- Disk ephemeral: SQLite di-reset ke data seed setiap server restart/deploy —
  untuk demo ini justru bagus (data selalu bersih), tapi **bukan** untuk produksi
- Untuk produksi sungguhan: gunakan disk persisten atau database eksternal
  (MySQL/PostgreSQL), lalu sesuaikan `DB_CONNECTION` di env var

<details>
<summary>Alternatif hosting lain</summary>

- **Render** — free 750 jam/bulan tanpa kartu, tapi sebagian pendaftar baru
  (tergantung region/IP) kena wajib verifikasi kartu. Konfigurasi sudah disiapkan
  di `render.yaml` (runtime Docker, plan free, health check `/login`).
- **Railway** — deteksi `Dockerfile` otomatis, trial $5 kredit.
- **Koyeb / Fly.io** — deploy Docker serupa, free tier terbatas.
- **VPS biasa** — upload repo, jalankan `composer install --no-dev`,
  arahkan vhost nginx/Apache ke folder `public/`, selesai.

</details>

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
tests/Feature/                      # test feature (PHPUnit)
```

## 🗄️ Struktur Database

| Tabel | Isi utama |
|-------|-----------|
| `users` | `nama`, `username` (unik), `password`, `role` (`siswa`/`penjual`/`admin`), `kelas`, `kantin_id` (untuk penjual), `saldo` |
| `kantins` | `nama` kantin |
| `menus` | `nama`, `harga`, `kategori` (makanan/minuman/snack), `emoji`, `stok` (nullable = tak terbatas), `foto`, `tersedia`, `kantin_id` |
| `orders` | `kode_ambil` (4 digit), `user_id`, `kantin_id`, `siswa_nama`, `siswa_kelas`, `total`, `status` (`diproses`/`siap`/`selesai`/`dibatalkan`), `jadwal_ambil`, `metode_bayar` (`qris`/`saldo`) |
| `order_items` | snapshot item pesanan: `order_id`, `menu_id`, `nama`, `harga`, `qty` |
| `saldo_transactions` | mutasi saldo: `jenis` (`topup`/`potong`/`refund`), `jumlah`, `keterangan` |
| `ratings` | `bintang` (1–5) per menu per pesanan, unik per kombinasi user+order+menu |

## 🔗 Route Utama

| Role | Route | Fungsi |
|------|-------|--------|
| Umum | `/login`, `/register` | autentikasi (role baru otomatis `siswa`) |
| Umum | `/profil`, `/asisten` | profil & chatbot AI |
| Siswa | `/siswa/menu` → `/siswa/keranjang` → `/siswa/bayar` | alur pemesanan |
| Siswa | `/siswa/pesanan` | riwayat, pesan lagi, rating |
| Penjual | `/penjual/pesanan` | papan pesanan, ubah status, cek kode ambil |
| Penjual | `/penjual/menu` | kelola menu (CRUD + toggle ketersediaan) |
| Admin | `/admin`, `/admin/laporan` | dashboard & laporan penjualan |
| Admin | `/admin/pengguna`, `/admin/kantin` | kelola pengguna (+top-up saldo) & kantin |

Semua route dilindungi middleware `auth` + `role:*`. Daftar lengkap ada di `routes/web.php`.

## 🛠️ Teknologi

- **Laravel 12** — Blade monolith, CSS inline (tanpa npm/build step)
- **SQLite** — file `database/database.sqlite`, dibuat otomatis
- **bacon/bacon-qr-code** — render QRIS sebagai SVG di sisi server
- **PHPUnit** — test feature: `php artisan test`

## 🧪 Testing

```bash
php artisan test
```

Test feature ada di `tests/Feature/`:
- `KantinTest.php` — alur inti (auth, pemesanan, pembayaran)
- `FiturBaruTest.php` — stok, foto menu, jadwal ambil, saldo & rating
- `ChatTest.php` — asisten AI
