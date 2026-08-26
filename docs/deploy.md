# Panduan Deploy KantinKu (Gratis)

Aplikasi ini bisa online gratis lewat **Railway** (disarankan) atau **Render**.
Keduanya deploy langsung dari repo GitHub.

---

## 0. Persiapan — Push ke GitHub

```bash
git add -A
git commit -m "Siapkan deployment"
git remote add origin https://github.com/USERNAME/kantinku.git
git push -u origin main
```

Buat APP_KEY dulu di komputer ini (nanti dipakai di hosting):

```bash
php artisan key:generate --show
```

Simpan output-nya (dimulai dengan `base64:...`).

> `.env`, database lokal, dan hasil build sudah di-ignore git — aman.

---

## 1. Railway (Disarankan — data tetap aman)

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
7. Isi data awal sekali saja lewat **Railway Shell** (tab service):
   ```bash
   php artisan db:seed --force
   ```
8. Selesai! Buka domain Railway → login seperti biasa
   (`admin/admin123`, `budi/budi123`, dll).

### Catatan penting Railway
- Foto menu yang diunggah penjual tersimpan di container, jadi akan hilang
  saat redeploy (data transaksi aman karena ada di Volume `/data`).
  Untuk demo ini tidak masalah — menu bawaan pakai emoji.
- Railway trial memberi kredit $5; kalau habis, project perlu plan Hobby.

---

## 2. Render (Alternatif)

Repo ini sudah berisi `render.yaml` (Blueprint).

1. Push repo ke GitHub.
2. Buka [dashboard.render.com](https://dashboard.render.com) → **New → Blueprint**
   → pilih repo `kantinku`.
3. Isi `APP_KEY` saat diminta (dari langkah persiapan).
4. Deploy, lalu jalankan seed sekali dari **Shell**:
   ```bash
   php artisan db:seed --force
   ```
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
