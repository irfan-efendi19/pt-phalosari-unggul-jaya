# Panduan Deploy ke InfinityFree (PT. Phalosari Unggul Jaya)

Dokumen ini menjelaskan langkah deploy project Laravel 13 + Vite + Filament ini ke **InfinityFree** agar routing, **CSS**, **JS**, font, gambar, dan upload berjalan dengan benar.

---

## Apa Saja yang Sudah Disiapkan di Project Ini?

1. **File dev Vite sudah dibersihkan & aset sudah di-build ulang (`public/build/`)**
   - `public/hot` dan `public/fonts-manifest.dev.json` sudah dihapus. File `public/hot` sebelumnya mengarah ke `https://pt-phalosari-unggul-jaya.test:5173`, yang menjadi penyebab utama CSS & JS gagal dimuat saat di-upload ke hosting.
   - `public/build/` sudah di-rebuild ulang menggunakan `npm run build` agar semua style Tailwind CSS dan JavaScript terbaru masuk ke bundle produksi.

2. **Root `.htaccess` khusus InfinityFree**
   - Mengarahkan semua request dari `htdocs/` ke folder `public/` tanpa mengubah URL browser.
   - Memblokir akses langsung ke file/folder sensitif (`.env`, `app/`, `config/`, `database/`, `vendor/`, `storage/logs`, `storage/app/private`, dll).
   - Tetap mengizinkan `/storage/{file}` diteruskan ke `public/storage/` atau fallback route Laravel.

3. **`public/.htaccess` aman untuk InfinityFree**
   - Direktif `Options -MultiViews -Indexes` dihapus karena sering memicu **HTTP 500** di InfinityFree.
   - Redirect trailing slash diubah dari `R=308` ke `R=301` agar kompatibel di semua server Apache.
   - Ditambahkan deklarasi MIME type (`mod_mime`) untuk `.js`, `.mjs`, `.css`, `.woff2`, `.woff`, `.svg`, dan `.webp`.

4. **Proteksi file `storage/.htaccess`**
   - Menolak akses HTTP langsung ke folder `htdocs/storage/`.

5. **Dukungan HTTPS & Proxy (`bootstrap/app.php` & `app/Providers/AppServiceProvider.php`)**
   - `trustProxies(at: '*')` diaktifkan agar SSL/proxy di InfinityFree/Cloudflare terdeteksi dengan benar.
   - `URL::forceScheme('https')` aktif otomatis ketika `APP_URL` diawali `https://`, sehingga CSS, JS, dan gambar tidak terkena error *Mixed Content*.

6. **Fallback `/storage/{path}` tanpa symlink (`routes/web.php` & `config/filesystems.php`)**
   - InfinityFree tidak menyediakan SSH dan tidak mendukung upload symlink `public/storage`.
   - `serve => false` disetel pada disk `local` di `config/filesystems.php` agar route bawaan `storage.local` Laravel tidak menimpa route fallback (file privat CV tetap aman & hanya bisa diunduh lewat Filament admin).
   - Route fallback `storage.fallback` otomatis menyajikan file dari `storage/app/public/` dengan proteksi *path traversal*.

7. **Template environment `.env.infinityfree.example`**
   - Sudah disetel ke `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, dan `IMAGE_DRIVER=gd`.

---

## Opsi Cepat: Upload Menggunakan Paket `.zip` (< 10 MB per File)

Karena total ukuran produksi Laravel + Filament (`vendor/` `--no-dev` sekitar 58 MB belum terkompresi) **tidak muat dalam 1 file `.zip` di bawah 10 MB**, project sudah dipaketkan menjadi **4 file `.zip`** di folder `deploy-infinityfree-zips/` yang masing-masing **strictly < 10 MB** (aman untuk batas upload File Manager InfinityFree):

| File | Ukuran | Isi |
|---|---|---|
| `1-phalosari-app-public.zip` | 9.14 MiB (9.58 MB) | Seluruh kode aplikasi, `public/` (`build/`, `css/`, `js/`, `fonts/`, `images/`, `.htaccess`), struktur `storage/`, `.htaccess` root, `.env.infinityfree.example`, `artisan`, `composer.json` |
| `2-phalosari-vendor-part1.zip` | 9.09 MiB (9.53 MB) | `vendor/autoload.php`, `vendor/composer/`, dan bagian 1 paket produksi |
| `2-phalosari-vendor-part2.zip` | 9.09 MiB (9.54 MB) | Bagian 2 paket produksi `vendor/` |
| `2-phalosari-vendor-part3.zip` | 1.56 MiB (1.63 MB) | Bagian 3 paket produksi `vendor/` |

> **Cara pakai:** Upload keempat file `.zip` langsung ke dalam folder **`htdocs/`** lalu **Extract** semuanya langsung di **`htdocs/`** (akan otomatis menggabungkan isi `vendor/`). Setelah selesai diekstrak, **hapus** keempat file `.zip` dari `htdocs/`, lalu lanjut ke langkah **2 (Import Database)** dan **4 (Konfigurasi `.env`)** di bawah.

Total file hasil ekstrak: **17.547 file** (jauh di bawah batas inode InfinityFree ~30.019 file).

---

## Langkah Deploy Manual ke InfinityFree

### 1. Siapkan `vendor/` Produksi (WAJIB agar tidak kena limit inode!)
InfinityFree membatasi jumlah file (*inode*) sekitar **30.019 file** per akun. Saat ini folder `vendor/` dengan paket dev berisi **21.000+ file**.
Jalankan di komputer lokal (PowerShell / Terminal):

```bash
composer install --no-dev --optimize-autoloader
```

> Jika Anda ingin tetap menjalankan test/Pest di lokal setelah deploy, cukup jalankan kembali `composer install` nanti.

*(Jika suatu saat Anda menjalankan `npm run dev` di lokal, pastikan jalankan `npm run build` lagi dan hapus `public/hot` serta `public/fonts-manifest.dev.json` sebelum upload ulang!)*

### 2. Export Database Lokal ke `.sql`
Karena InfinityFree tidak menyediakan akses terminal/`php artisan migrate`:
1. Buka phpMyAdmin / HeidiSQL / TablePlus di lokal.
2. Pilih database **`phalosari`** → **Export** ke file `.sql`.
3. Di **Client Area / VistaPanel InfinityFree** → **MySQL Databases**, buat database baru dan catat `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
4. Buka **phpMyAdmin** di InfinityFree → pilih database baru → **Import** file `.sql` tadi.

### 3. Upload File ke Folder `htdocs/` via FTP (FileZilla)
Gunakan FTP client (mis. **FileZilla**), jangan pakai File Manager web karena jumlah file banyak.

**Upload isi root project ini ke dalam folder `htdocs/`:**
- `app/`
- `bootstrap/` *(kosongkan file cache lama kecuali `packages.php` & `services.php` bila perlu)*
- `config/`
- `database/` *(opsional jika DB sudah di-import ke MySQL)*
- `public/` *(pastikan `public/build/`, `public/css/`, `public/js/`, `public/fonts/`, `public/images/`, `public/.htaccess`, `public/index.php` ikut ter-upload)*
- `resources/`
- `routes/`
- `storage/` *(kosongkan isi `storage/framework/views/`, `storage/framework/cache/data/`, `storage/framework/sessions/`, dan `storage/logs/laravel.log` agar bersih)*
- `vendor/` *(hasil `composer install --no-dev --optimize-autoloader`)*
- `.htaccess` *(file root `.htaccess`)*
- `artisan`
- `composer.json`

**JANGAN upload:**
- `node_modules/`
- `.git/`
- `tests/`
- `public/hot` *(jika muncul lagi setelah `npm run dev`)*
- `public/fonts-manifest.dev.json` *(jika muncul lagi setelah `npm run dev`)*
- `public/storage` *(symlink lokal — di InfinityFree akan ditangani route fallback)*
- `.env` lokal *(ganti dengan `.env.infinityfree.example`)*

> Pastikan folder `storage/` dan `bootstrap/cache/` memiliki izin tulis (`755` atau `775`).

### 4. Konfigurasi File `.env` di Server
1. Upload `.env.infinityfree.example` ke `htdocs/` lalu rename menjadi `.env`.
2. Edit `.env`:
   - Isi **`APP_KEY`** dengan nilai yang sama persis dari `.env` lokal Anda.
   - Isi **`APP_URL`** dengan domain InfinityFree Anda (gunakan `https://...` bila SSL aktif).
   - Isi **`DB_HOST`**, **`DB_DATABASE`**, **`DB_USERNAME`**, **`DB_PASSWORD`** dari VistaPanel.
3. Simpan.

### 5. Checklist Verifikasi Setelah Upload
- Buka `https://nama-domain-anda.infinityfreeapp.com` di browser.
- Tekan **F12 → tab Network** (reload dengan **Ctrl+Shift+R**):
  - Pastikan `public-*.css`, `public-*.js`, `fa-solid-900-*.woff2` semuanya status **200** (bukan 404 atau gagal koneksi ke `.test:5173`).
- Cek halaman `/produk`, `/tentang-kami`, `/sertifikasi`, `/kontak`, `/karir`.
- Cek halaman admin `/admin` (pastikan `/css/filament/filament/app.css` dan `/js/filament/...` status **200**).
- Jika muncul error **500**, sementara ubah `APP_DEBUG=true` di `.env` atau aktifkan **Display Errors** di Control Panel InfinityFree → **PHP Options** untuk melihat pesan errornya. Setelah beres, kembalikan `APP_DEBUG=false`.
- Pastikan **PHP Version** di Control Panel InfinityFree adalah **PHP 8.3+** (direkomendasikan **PHP 8.4** untuk Laravel 13).

---

## Troubleshooting Cepat

| Gejala | Penyebab Umum | Solusi |
|---|---|---|
| Tampilan polos tanpa CSS/JS | `public/hot` ikut ter-upload atau `public/build/` tidak lengkap | Hapus `htdocs/public/hot`, pastikan seluruh isi `public/build/` ter-upload |
| Error *Mixed Content* di Console | `APP_URL` masih `http://` padahal situs dibuka via `https://` | Ubah `APP_URL=https://domain-anda` di `.env` |
| HTTP 500 langsung di semua halaman | PHP version terlalu lama atau ada directive `Options` di `.htaccess` | Gunakan PHP 8.3/8.4 di panel & pastikan `.htaccess` sesuai repo ini |
| Gambar upload dari admin 404 | File ada di `storage/app/public/` tapi `public/storage` bukan symlink | Pastikan root `.htaccess` & route fallback `/storage/{path}` di `routes/web.php` sudah ter-upload |
| Gagal upload file / kuota penuh | `vendor/` dev atau `node_modules/` ikut ter-upload | Hapus `node_modules/` dan pakai `composer install --no-dev --optimize-autoloader` |
