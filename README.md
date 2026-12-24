# Website & Panel Admin — PT. Phalosari Unggul Jaya

Aplikasi web profil perusahaan, katalog produk, sistem permintaan penawaran (quote request), manajemen karir, dan panel admin berbasis **Laravel 13**, **Inertia.js v3 + Vue 3**, dan **Filament**.

## Tech Stack

- **Backend:** PHP `^8.3`, Laravel `^13.17`, Laravel Fortify, Laravel Wayfinder
- **Admin Panel:** Filament (`/admin`)
- **Frontend:** Inertia.js v3, Vue 3, TypeScript, Tailwind CSS v4, Vite Plus (`vp`)
- **Pengolahan Gambar:** Intervention Image v3 (konversi otomatis upload gambar admin ke **WebP**)
- **Database:** MySQL / MariaDB (disarankan untuk production), PostgreSQL, atau SQLite (default `.env.example` untuk lokal)
- **Testing & Quality:** Pest v5, PHPStan/Larastan, Laravel Pint, `vue-tsc`

## Fitur Utama

- **Halaman Publik:** Beranda, Tentang Kami, Katalog & Detail Produk per Kategori, Sertifikasi, Unduh Katalog PDF (`/katalog-pdf`), Karir & Formulir Lamaran, Kontak & Permintaan Penawaran, Kebijakan Privasi, Sitemap (`/sitemap.xml`), dan `robots.txt`.
- **Panel Admin (`/admin`):** Manajemen Produk, Kategori Produk, Sertifikasi, Lowongan Karir, Lamaran Kerja, Permintaan Penawaran, Pengguna, Pengaturan Situs, serta Activity Log.
- **Optimasi Gambar Otomatis:** Setiap gambar yang diunggah melalui panel admin otomatis dikonversi ke format `.webp`, dikompresi, dan dibatasi dimensinya (`config/image.php`).
- **Health Check:** Endpoint bawaan `/up` untuk monitoring uptime server.

---

## Tampilan Aplikasi

### Beranda
![Halaman Beranda PT. Phalosari Unggul Jaya](feature/Screenshot%202026-12-19%20115811.png)

### Katalog Produk
![Halaman Katalog Produk](feature/Screenshot%202026-12-19%20115834.png)

### Karir & Talenta
![Halaman Karir dan Lowongan Kerja](feature/Screenshot%202026-12-19%20115855.png)

---

## Persyaratan Sistem

Pastikan lingkungan lokal maupun server production memenuhi kebutuhan berikut:

- **PHP:** `>= 8.3`
- **Ekstensi PHP Wajib:**
  - Standar Laravel: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `session`, `tokenizer`, `xml`
  - Tambahan umum (Filament & Laravel): `bcmath`, `intl`, `zip`
  - Driver Database: `pdo_mysql` (MySQL/MariaDB), `pdo_pgsql` (PostgreSQL), atau `pdo_sqlite` (SQLite)
  - Pengolahan Gambar WebP: **`imagick`** atau **`gd`** dengan dukungan **WebP** aktif
- **Composer:** `2.x`
- **Node.js:** `24.x` (lihat `.nvmrc`) + `npm`
- **Database:** MySQL `8.0+` / MariaDB `10.6+` (direkomendasikan untuk production)
- **Web Server (Production):** Nginx + PHP-FPM (direkomendasikan) atau Apache (`mod_rewrite` aktif)

### Cek Dukungan WebP di PHP

```bash
php -r "var_dump(extension_loaded('gd') && function_exists('imagewebp'));"
php -r "var_dump(extension_loaded('imagick') && in_array('WEBP', Imagick::queryFormats('WEBP')));"
```

Minimal salah satu perintah di atas harus menghasilkan `bool(true)`.

---

## Instalasi Lokal (Development)

### 1. Clone Repository

```bash
git clone <url-repository-anda> pt-phalosari-unggul-jaya
cd pt-phalosari-unggul-jaya
```

### 2. Setup Cepat (Otomatis)

Repository menyediakan script Composer untuk setup awal:

```bash
composer run setup
php artisan storage:link
php artisan db:seed
```

> Script `composer run setup` menjalankan: `composer install`, menyalin `.env.example` ke `.env`, `php artisan key:generate`, `php artisan migrate --force`, `npm install`, dan `npm run build`.

### 3. Atau Setup Manual (Langkah demi Langkah)

1. **Install dependency PHP & Node.js:**

   ```bash
   composer install
   npm install
   ```

2. **Siapkan file environment & application key:**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Atur konfigurasi database di `.env`:**

   - Menggunakan **SQLite** (default):
     ```env
     DB_CONNECTION=sqlite
     ```
     Pastikan file `database/database.sqlite` tersedia (`touch database/database.sqlite` di Linux/macOS).

   - Menggunakan **MySQL / MariaDB**:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=phalosari_db
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Jalankan migrasi, seeder, dan buat symlink storage:**

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build aset frontend (sekali jalan) atau jalankan mode dev:**

   ```bash
   # Build untuk testing hasil production di lokal
   npm run build

   # Atau jalankan server dev Laravel + Vite sekaligus
   composer run dev
   ```

   Jika ingin menjalankan proses dev secara terpisah di dua terminal:
   ```bash
   php artisan serve
   npm run dev
   ```

6. **Akses aplikasi:**
   - Website Publik: `http://localhost:8000` (atau domain Laravel Herd seperti `http://pt-phalosari-unggul-jaya.test`)
   - Panel Admin Filament: `http://localhost:8000/admin`

### Akun Default (Hasil Seeder)

Seeder `DatabaseSeeder` membuat 3 akun awal berikut:

| Role | Email | Password Default |
| --- | --- | --- |
| `super_admin` | `admin@phalosari.co.id` | `Phalosari#2026!` |
| `editor` | `marketing@phalosari.co.id` | `Phalosari#2026!` |
| `sales` | `sales@phalosari.co.id` | `Phalosari#2026!` |

> **Penting:** Untuk server production, segera ganti password semua akun default setelah login pertama kali (atau ubah data seeder sebelum dijalankan).

---

## Konfigurasi Penting (`.env`)

Selain konfigurasi standar Laravel, aplikasi ini menggunakan variabel berikut untuk optimasi gambar (`config/image.php`):

```env
IMAGE_DRIVER=auto          # Pilihan: auto | imagick | gd
IMAGE_DISK=public          # Disk penyimpanan hasil konversi WebP
IMAGE_WEBP_QUALITY=80      # Kualitas kompresi WebP (1-100)
IMAGE_MAX_WIDTH=1920       # Lebar maksimum gambar dalam piksel (tanpa upscale)
IMAGE_MAX_UPLOAD_KB=10240  # Batas ukuran upload gambar asli (10 MB)
```

### Contoh Pengaturan `.env` untuk Production

```env
APP_NAME="PT. Phalosari Unggul Jaya"
APP_ENV=production
APP_KEY=base64:...   # Hasil dari: php artisan key:generate
APP_DEBUG=false
APP_URL=https://domainanda.com

APP_LOCALE=id
APP_FALLBACK_LOCALE=en

LOG_CHANNEL=stack
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=user_database
DB_PASSWORD=password_kuat

SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=database
CACHE_STORE=database
FILESYSTEM_DISK=local

MAIL_MAILER=smtp
MAIL_HOST=smtp.domainanda.com
MAIL_PORT=587
MAIL_USERNAME=email@domainanda.com
MAIL_PASSWORD=password_smtp
MAIL_FROM_ADDRESS="noreply@domainanda.com"
MAIL_FROM_NAME="${APP_NAME}"

IMAGE_DRIVER=auto
IMAGE_DISK=public
IMAGE_WEBP_QUALITY=80
IMAGE_MAX_WIDTH=1920
IMAGE_MAX_UPLOAD_KB=10240
```

Catatan perilaku production di kode aplikasi:
- **Force HTTPS otomatis:** Jika `APP_URL` diawali `https://`, Laravel otomatis memaksa seluruh URL menggunakan skema HTTPS (`AppServiceProvider`).
- **Reverse Proxy:** `trustProxies(at: '*')` sudah aktif di `bootstrap/app.php`, siap digunakan di belakang Nginx, Load Balancer, atau Cloudflare.
- **Proteksi database:** Saat `APP_ENV=production`, perintah destruktif seperti `migrate:fresh` atau `db:wipe` otomatis diblokir oleh `DB::prohibitDestructiveCommands`.
- **Kebijakan password:** Saat `APP_ENV=production`, validasi password default mewajibkan minimal 12 karakter (huruf besar, huruf kecil, angka, simbol, dan tidak termasuk daftar password bocor).

---

## Panduan Deployment (Umum)

### Opsi A: VPS Ubuntu dengan Nginx + PHP-FPM (Direkomendasikan)

#### 1. Siapkan Server & Paket Dasar

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server git curl unzip supervisor \
  php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring php8.3-xml \
  php8.3-curl php8.3-zip php8.3-bcmath php8.3-intl php8.3-gd php8.3-imagick
```

Install **Composer** dan **Node.js 24** (misalnya via NodeSource atau NVM):

```bash
# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Node.js 24 (via NodeSource)
curl -fsSL https://deb.nodesource.com/setup_24.x | sudo -E bash -
sudo apt install -y nodejs
```

Pastikan versi PHP & Node sesuai:

```bash
php -v
node -v
composer --version
```

#### 2. Buat Database MySQL

```bash
sudo mysql
```

```sql
CREATE DATABASE phalosari_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'phalosari_user'@'localhost' IDENTIFIED BY 'password_sangat_kuat';
GRANT ALL PRIVILEGES ON phalosari_db.* TO 'phalosari_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### 3. Clone Kode & Install Dependency

```bash
sudo mkdir -p /var/www/phalosari
sudo chown -R $USER:www-data /var/www/phalosari
git clone <url-repository-anda> /var/www/phalosari
cd /var/www/phalosari

# Install dependency PHP production
composer install --no-dev --optimize-autoloader --no-interaction

# Siapkan environment
cp .env.example .env
php artisan key:generate
nano .env   # Sesuaikan konfigurasi production seperti contoh di atas

# Install & build aset frontend
# (Catatan: Vite Wayfinder menjalankan PHP saat build, pastikan composer install & .env sudah siap)
npm ci
npm run build
```

Pastikan file `public/hot` **tidak ada** di server production:

```bash
rm -f public/hot
```

#### 4. Migrasi Database, Storage Link & Optimasi Laravel

```bash
php artisan migrate --force
# Jalankan seeder hanya saat instalasi awal jika membutuhkan data awal & akun admin
php artisan db:seed --force

php artisan storage:link
php artisan optimize
```

#### 5. Atur Permission Folder

```bash
sudo chown -R www-data:www-data /var/www/phalosari/storage /var/www/phalosari/bootstrap/cache
sudo chmod -R 775 /var/www/phalosari/storage /var/www/phalosari/bootstrap/cache
```

#### 6. Konfigurasi Batas Upload PHP (`php.ini`)

Karena batas upload gambar default aplikasi adalah 10 MB (`IMAGE_MAX_UPLOAD_KB=10240`), sesuaikan `/etc/php/8.3/fpm/php.ini`:

```ini
upload_max_filesize = 15M
post_max_size = 16M
memory_limit = 256M
```

Restart PHP-FPM:

```bash
sudo systemctl restart php8.3-fpm
```

#### 7. Konfigurasi Nginx

Buat file `/etc/nginx/sites-available/phalosari`:

```nginx
server {
    listen 80;
    server_name domainanda.com www.domainanda.com;
    root /var/www/phalosari/public;

    index index.php index.html;
    charset utf-8;
    client_max_body_size 15M;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan site dan reload Nginx:

```bash
sudo ln -s /etc/nginx/sites-available/phalosari /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

#### 8. Pasang SSL (HTTPS) dengan Certbot

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d domainanda.com -d www.domainanda.com
```

#### 9. Queue Worker dengan Supervisor (Opsional, Jika Menggunakan Queue)

Karena default `.env` memakai `QUEUE_CONNECTION=database`, jika Anda menambahkan job background/email antrian, aktifkan worker via Supervisor di `/etc/supervisor/conf.d/phalosari-worker.conf`:

```ini
[program:phalosari-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/phalosari/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/phalosari/storage/logs/worker.log
stopwaitsecs=3600
```

Aktifkan Supervisor:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start phalosari-worker:*
```

#### 10. Prosedur Update / Redeploy Rutin

```bash
cd /var/www/phalosari
php artisan down

git pull origin main
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build
php artisan migrate --force
php artisan optimize
php artisan queue:restart

php artisan up
```

---

### Opsi B: VPS / Server dengan Apache

Jika menggunakan Apache, pastikan modul `mod_rewrite` aktif dan arahkan `DocumentRoot` ke folder `public` (`public/.htaccess` sudah tersedia di repository):

```apache
<VirtualHost *:80>
    ServerName domainanda.com
    DocumentRoot /var/www/phalosari/public

    <Directory /var/www/phalosari/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/phalosari-error.log
    CustomLog ${APACHE_LOG_DIR}/phalosari-access.log combined
</VirtualHost>
```

```bash
sudo a2enmod rewrite
sudo systemctl reload apache2
```

---

### Opsi C: Shared Hosting Standar (cPanel / Plesk / DirectAdmin)

Untuk shared hosting berbayar standar yang menyediakan akses **SSH/Terminal**, **PHP 8.3+**, dan pengaturan **Document Root**:

1. Upload/clone kode aplikasi ke folder di luar web root publik (misalnya `/home/user/phalosari`).
2. Arahkan **Document Root** domain/subdomain ke `/home/user/phalosari/public`.
3. Pilih versi **PHP 8.3+** dan aktifkan ekstensi `intl`, `zip`, `gd`/`imagick` (WebP), `mbstring`, `fileinfo`, `pdo_mysql`.
4. Sesuaikan `upload_max_filesize = 15M` dan `post_max_size = 16M` di menu **Select PHP Version / MultiPHP INI Editor**.
5. Melalui SSH/Terminal:
   ```bash
   cd ~/phalosari
   composer install --no-dev --optimize-autoloader --no-interaction
   cp .env.example .env
   php artisan key:generate
   # Edit .env (DB, APP_URL, APP_ENV=production, APP_DEBUG=false)
   php artisan migrate --force
   php artisan db:seed --force   # Hanya saat instalasi awal
   php artisan storage:link
   php artisan optimize
   ```
6. **Build aset frontend:** Jika hosting tidak memiliki Node.js 24, jalankan `npm ci && npm run build` di komputer lokal (setelah `composer install` & `.env` siap), lalu upload folder `public/build` ke server. Pastikan file `public/hot` tidak ikut terupload.

---

## Verifikasi & Pengujian

Setelah deploy, pastikan endpoint berikut berjalan baik:

- `https://domainanda.com/up` — Health check Laravel (harus mengembalikan HTTP `200`).
- `https://domainanda.com/` — Halaman publik tampil normal beserta gambar & aset CSS/JS.
- `https://domainanda.com/admin` — Halaman login panel admin Filament dapat diakses.
- Coba unggah 1 gambar JPG/PNG di panel admin dan pastikan tersimpan sebagai `.webp` serta tampil di halaman publik.

Untuk menjalankan pemeriksaan kualitas & pengujian di lingkungan development:

```bash
# Cek & test menyeluruh (lint frontend, type check, lint PHP, PHPStan, Pest)
composer run ci:check

# Perintah individual
composer run test            # Pest + Pint check + PHPStan
composer run lint            # Auto-format PHP dengan Pint
composer run types:check     # Analisis statis PHPStan
npm run check                # Lint/format check frontend (Vite Plus)
npm run types:check          # Type-check TypeScript/Vue
```

---

## Troubleshooting

- **Gambar yang diupload tidak muncul (`404`):**
  Pastikan sudah menjalankan `php artisan storage:link` dan nilai `APP_URL` di `.env` sudah sesuai dengan URL asli aplikasi. Jika server tidak mengizinkan symlink, pastikan route fallback `/storage/{path}` aktif dan file berada di `storage/app/public`.
- **Gagal upload/konversi gambar di panel admin:**
  - Cek apakah ekstensi `imagick` atau `gd` memiliki dukungan **WebP** (lihat bagian [Cek Dukungan WebP di PHP](#cek-dukungan-webp-di-php)).
  - Cek batas ukuran file di `php.ini` (`upload_max_filesize`, `post_max_size`) dan Nginx (`client_max_body_size`).
  - Lihat detail error di `storage/logs/laravel.log`.
- **Halaman blank atau mencoba memuat aset dari `localhost:5173`:**
  Hapus file `public/hot` lalu jalankan ulang `npm run build`.
- **Error saat `npm run build` terkait Wayfinder:**
  Plugin `@laravel/vite-plugin-wayfinder` memanggil Artisan saat build. Pastikan `composer install` sudah dijalankan, versi PHP `>= 8.3`, dan file `.env` sudah tersedia sebelum menjalankan `npm run build`.
- **Perubahan `.env` tidak langsung berefek di production:**
  Jalankan `php artisan optimize` (atau `php artisan config:clear && php artisan config:cache`).
- **Error `500` permission denied di `storage` atau `bootstrap/cache`:**
  Pastikan pemilik dan izin folder sesuai dengan user web server (`www-data` di Ubuntu/Debian).