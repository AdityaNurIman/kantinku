# Panduan Deploy KantinKu (Gratis)

Aplikasi ini bisa online gratis lewat **Koyeb** (tanpa kartu kredit),
**Railway**, atau **Render**. Semua deploy langsung dari repo GitHub.
Repo sudah berisi `Dockerfile` (untuk Koyeb), `railway.json`, dan `render.yaml`.

---

## 0. Persiapan — Push ke GitHub

```bash
git add -A
git commit -m "Siapkan deployment"
git push
```

Buat APP_KEY dulu di komputer ini (nanti dipakai di hosting):

```bash
php artisan key:generate --show
```

Simpan output-nya (dimulai dengan `base64:...`).

> `.env`, database lokal, dan hasil build sudah di-ignore git — aman.

---

## 1. Koyeb (Tanpa kartu kredit — disarankan)

1. Buka [app.koyeb.com](https://app.koyeb.com) → **Sign up with GitHub**.
2. **Create App / Overview → Create Web Service** → pilih repo `kantinku`
   (klik *Configure GitHub access* bila diminta).
3. **Builder**: pilih **Dockerfile** (biasanya terdeteksi otomatis).
4. **Exposed port**: `8000`, protocol `HTTP`.
5. **Health check** (opsional tapi bagus): path `/up`.
6. Tambahkan **Environment variables**:

   | Variable | Nilai |
   |---|---|
   | `APP_KEY` | hasil dari `php artisan key:generate --show` |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `LOG_CHANNEL` | `stderr` |

7. **Instance**: pilih yang **Free** → klik **Deploy**.
8. Tunggu build ±5 menit, lalu buka URL `https://<nama-app>.koyeb.app`.
9. Login: `admin/admin123` (admin), `budi/budi123` (siswa).

### Catatan penting Koyeb free
- Database SQLite & foto tersimpan di container → kembali kosong setiap kali
  deploy ulang (cukup untuk demo; data transaksi live tidak tahan lama).
- Instance free "tidur" saat idle; request pertama agak lambat.

---

## 2. Railway (Trial $5 — data tetap aman)

Repo ini sudah berisi `railway.json` (build + start otomatis).

1. Buka [railway.app](https://railway.app) → **Login with GitHub**.
2. **New Project** → **Deploy from GitHub repo** → pilih repo `kantinku`.
3. Saat service terbentuk, buka tab **Variables** dan tambahkan:

   | Variable | Nilai |
   |---|---|
   | `APP_KEY` | hasil dari `php artisan key:generate --show` |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_URL` | isi nanti setelah dapat domain |
   | `DB_CONNECTION` | `sqlite` |
   | `DB_DATABASE` | `/data/kantinku.sqlite` |
   | `LOG_CHANNEL` | `stderr` |
   | `GEMINI_API_KEY` | (opsional, untuk Kanti AI) |

4. Agar database tidak hilang saat deploy ulang, tambahkan **Volume**:
   - Klik service → tab **Settings/Volume** → **New Volume**
   - Mount path: `/data`
5. Tunggu build selesai, lalu **Settings → Networking → Generate Domain**.
6. Salin domain tersebut ke variable `APP_URL` (mis. `https://kantinku.up.railway.app`)
   agar link & QRIS memakai alamat benar.
7. Selesai! Data awal (akun & menu demo) ter-seed **otomatis** saat pertama
   kali start — hanya jika database masih kosong.
   Buka domain Railway → login seperti biasa
   (`admin/admin123`, `budi/budi123`, dll).

### Catatan penting Railway
- Foto menu yang diunggah penjual tersimpan di container, jadi akan hilang
  saat redeploy (data transaksi aman karena ada di Volume `/data`).
  Untuk demo ini tidak masalah — menu bawaan pakai emoji.
- Railway trial memberi kredit $5; kalau habis, project perlu plan Hobby.

---

## 3. Render (Alternatif)

Repo ini sudah berisi `render.yaml` (Blueprint).

1. Push repo ke GitHub.
2. Buka [dashboard.render.com](https://dashboard.render.com) → **New → Blueprint**
   → pilih repo `kantinku`.
3. Isi `APP_KEY` saat diminta (dari langkah persiapan).
4. Deploy — data awal ter-seed otomatis saat aplikasi start pertama kali.
5. Salin URL aplikasi ke env var `APP_URL` lalu deploy ulang.

### Catatan penting Render
- Plan **free tidak punya disk permanen**: SQLite ikut reset tiap redeploy.
  Cocok untuk demo singkat, tidak untuk pemakaian nyata.
- Free instance "tidur" setelah ±15 menit idle (request pertama lambat).

---

## Checklist setelah online

- [ ] Halaman login terbuka dengan HTTPS
- [ ] Login admin & siswa berhasil
- [ ] Tambah ke keranjang → bayar → kode ambil muncul
- [ ] QRIS tampil (butuh koneksi internet di HP pemindai)
