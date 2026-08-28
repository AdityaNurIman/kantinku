# Deploy KantinKu ke InfinityFree (Gratis, Tanpa Kartu Kredit)

InfinityFree memberi hosting PHP + MySQL gratis tanpa kartu. Karena tidak ada
SSH/CLI, deploy dilakukan lewat FTP dan migrasi database lewat browser.

File bantuan sudah disiapkan di folder `infinityfree/`:
- `.htaccess`        → taruh di root htdocs (rewrite ke public/index.php)
- `migrate-once.php` → trigger migrate + seed lewat browser
- `env.production.example` → template `.env` untuk MySQL InfinityFree

---

## Cara A: GitHub Actions (otomatis, tanpa FTP manual)

Workflow ada di `.github/workflows/deploy-infinityfree.yml`. Setiap push ke
`main` (atau tombol **Run workflow**) akan: `composer install` → `npm run build`
→ tulis `.env` → upload seluruh project ke `htdocs` via **FTPS**.

### 1. Tambahkan Secrets di repo GitHub
**Settings → Secrets and variables → Actions → New repository secret**:

| Nama secret      | Isi                                                                 |
|------------------|---------------------------------------------------------------------|
| `FTP_SERVER`     | host FTP InfinityFree (mis. `ftpupload.net` dari panel FTP Details) |
| `FTP_USERNAME`   | username FTP (format `epiz_XXXXXXX`)                               |
| `FTP_PASSWORD`   | password FTP                                                        |
| `FTP_SERVER_DIR` | direktori tujuan, biasanya `/htdocs/`                              |
| `ENV_FILE`       | **isi lengkap** file `.env` production (pakai `infinityfree/.env.production` yang sudah diisi kredensial MySQL & `APP_URL` — jangan pakai placeholder) |

### 2. Jalankan
Push ke `main` atau klik **Actions → Deploy to InfinityFree (FTPS) → Run workflow**.

### 3. Migrasi & seed (tetap lewat browser, karena CI tak bisa jangkau DB InfinityFree)
1. Pastikan `migrate-once.php` sudah ter-upload ke root (otomatis ikut deploy).
2. Buka:
   ```
   https://DOMAIN-KAMU.infinityfreeapp.com/migrate-once.php?token=c53f617208eda49b
   ```
3. Pastikan `migrate` & `seed` sukses, lalu **HAPUS** `migrate-once.php`.
4. Kalau perlu, set permission `storage/` & `bootstrap/cache/` ke **755/777**
   lewat File Manager InfinityFree.

---

## 1. Buat akun & hosting (free, no card)
1. Daftar di [infinityfree.net](https://infinityfree.net) (gratis, tanpa kartu).
2. **Create Account** → isi domain gratis (mis. `kantinku.infinityfreeapp.com`).
3. Di **Client Area**, buka **MySQL Databases** → buat database.
   Catat: MySQL Host, Database Name, Username, Password.
4. Buka **File Manager** atau gunakan FTP (lihat **FTP Details** di panel).

## 2. Siapkan file lokal
1. Generate APP_KEY:
   ```bash
   php artisan key:generate --show
   ```
   Copy hasilnya (mulai `base64:...`).
2. Copy `infinityfree/env.production.example` → `.env` (di root proyek),
   lalu isi `APP_KEY`, `APP_URL`, dan kredensial MySQL dari langkah 1.
3. Pastikan `public/build/` dan `vendor/` ada (sudah ada setelah `composer install`
   & `npm run build` di lokal).

## 3. Upload ke htdocs (via FTP / File Manager)
Upload **semua** isi proyek ke folder `htdocs`, termasuk:
- `app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`,
  `routes/`, `storage/`, `vendor/`, `public/build/`, `.env`
- `infinityfree/.htaccess` → upload sebagai **`.htaccess`** di root `htdocs`
- `infinityfree/migrate-once.php` → upload ke root `htdocs`

> JANGAN upload `node_modules/`, `.git/`, `tests/`, `docs/` (tidak perlu & berat).

## 4. Atur permission (jika lewat File Manager)
Set `storage/` dan `bootstrap/cache/` ke **755** (atau 777 kalau perlu tulis).

## 5. Jalankan migrasi & seed (tanpa SSH)
1. Edit `migrate-once.php`, ganti `GANTI_DENGAN_TOKEN_RAHASIA` dengan token apa saja.
2. Buka browser:
   ```
   https://DOMAIN-KAMU.infinityfreeapp.com/migrate-once.php?token=TOKEN_RAHASIA
   ```
3. Pastikan output `migrate` & `seed` sukses.
4. **HAPUS** `migrate-once.php` dari server setelah selesai.

## 6. Selesai
Buka `https://DOMAIN-KAMU.infinityfreeapp.com` → login:
- admin / admin123
- budi / budi123

---

## Catatan & kendala umum
- **storage:link gagal** (symlink di-disable): copy isi `storage/app/public`
  ke `public/storage` secara manual.
- **Error 500**: cek `storage/logs/laravel.log`; biasanya permission atau
  `APP_KEY`/`DB_` salah di `.env`.
- **Upload lambat**: `vendor/` besar; gunakan FileZilla (FTP)而不是 web file manager.
- Database **awet** (tidak reset) karena pakai MySQL, beda dengan demo SQLite.
- InfinityFree ada batas CPU/entry process — cukup untuk demo, bukan produksi.
