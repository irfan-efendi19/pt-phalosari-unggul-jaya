# PRD: Konversi WebP & Kompresi Otomatis Upload Gambar Admin

**Versi:** 1.0 · **Status:** Draft · **Penulis:** Irfan

## 1. Ringkasan

Setiap gambar yang diunggah admin melalui panel admin otomatis dikonversi ke format **WebP** dan dikompresi sebelum disimpan. Tujuannya mengurangi ukuran file, mempercepat loading halaman, dan menghemat storage, tanpa mengubah alur kerja admin.

## 2. Latar Belakang & Masalah

- Admin sering mengunggah gambar langsung dari kamera/HP atau hasil desain dengan ukuran besar (2–10 MB, JPG/PNG).
- Gambar besar memperlambat halaman, boros kuota pengunjung (mayoritas mobile), dan membebani storage serta bandwidth.
- Kompresi manual sebelum upload merepotkan dan tidak konsisten.

## 3. Tujuan & Metrik Keberhasilan

| Tujuan                   | Metrik                                                                             |
| ------------------------ | ---------------------------------------------------------------------------------- |
| Mengurangi ukuran gambar | Rata-rata ukuran file turun minimal 60% dibanding file asli                        |
| Format seragam           | 100% gambar baru tersimpan sebagai `.webp`                                         |
| Kualitas tetap baik      | Tidak ada artefak yang terlihat jelas pada tampilan normal                         |
| Tidak mengganggu admin   | Proses upload tetap selesai dalam waktu wajar (target < 3 detik untuk gambar 5 MB) |

## 4. Ruang Lingkup

**Termasuk (In Scope)**

- Semua form upload gambar di panel admin (thumbnail, banner, galeri, foto produk/undangan, dll.).
- Format input: JPG/JPEG, PNG, GIF (statis), BMP, dan WebP.
- Konversi ke WebP + kompresi + pembatasan dimensi maksimum.

**Tidak Termasuk (Out of Scope)**

- Migrasi/konversi ulang gambar lama (dibahas sebagai fase 2, lihat bagian 10).
- Upload oleh pengguna non-admin.
- File SVG, GIF animasi, dan video.
- CDN dan image resizing on-the-fly.

## 5. Pengguna

**Admin/konten editor**: mengunggah gambar tanpa perlu memikirkan format atau ukuran.

## 6. Kebutuhan Fungsional

| ID    | Kebutuhan                                                                                                              | Prioritas |
| ----- | ---------------------------------------------------------------------------------------------------------------------- | --------- |
| FR-01 | Setiap upload gambar oleh admin otomatis dikonversi ke WebP sebelum disimpan.                                          | Wajib     |
| FR-02 | Gambar dikompresi dengan kualitas default 80 (dapat diatur lewat config/`.env`).                                       | Wajib     |
| FR-03 | Dimensi dibatasi maksimum (default lebar 1920 px), rasio asli dipertahankan, dan gambar tidak diperbesar (no upscale). | Wajib     |
| FR-04 | File asli tidak disimpan; hanya versi WebP yang disimpan di storage.                                                   | Wajib     |
| FR-05 | Nama file di-generate unik (mis. UUID/slug + timestamp) dengan ekstensi `.webp`.                                       | Wajib     |
| FR-06 | Validasi upload: hanya MIME gambar yang diizinkan dan ukuran maksimum file asli (default 10 MB).                       | Wajib     |
| FR-07 | Jika file sudah WebP, tetap dikompresi ulang dan dibatasi dimensinya.                                                  | Wajib     |
| FR-08 | Orientasi EXIF dikoreksi sebelum konversi, lalu metadata EXIF dihapus (privasi, termasuk data lokasi GPS).             | Wajib     |
| FR-09 | Transparansi PNG dipertahankan pada hasil WebP.                                                                        | Wajib     |
| FR-10 | Jika konversi gagal, tampilkan pesan error yang jelas dan jangan menyimpan file apa pun.                               | Wajib     |
| FR-11 | Pengaturan kualitas dan lebar maksimum dapat diubah lewat config tanpa mengubah kode.                                  | Sebaiknya |
| FR-12 | Proses berat (gambar besar) dapat dijalankan lewat queue.                                                              | Opsional  |

## 7. Kebutuhan Non-Fungsional

- **Performa:** konversi gambar 5 MB selesai < 3 detik pada server standar; batas memori PHP tidak terlampaui.
- **Kompatibilitas:** WebP didukung semua browser modern; tidak perlu fallback kecuali ada kebutuhan khusus (mis. email).
- **Keamanan:** validasi MIME sebenarnya (bukan hanya ekstensi), nama file asli tidak dipakai, dan file disimpan di disk yang aman.
- **Maintainability:** logika konversi berada di satu service/helper reusable, bukan duplikat di tiap controller.
- **Logging:** catat error konversi beserta konteksnya (user, nama file, pesan error).

## 8. Rancangan Teknis (Laravel)

- **Library:** Intervention Image v3 dengan driver **Imagick** (atau GD jika Imagick tidak tersedia). Pastikan server mendukung WebP (`gd_info()` atau `Imagick::queryFormats('WEBP')`).
- **Service:** buat `App\Services\ImageOptimizer` dengan method utama `store(UploadedFile $file, string $directory): string` yang mengembalikan path file `.webp`.
- **Alur proses:**
    1. Validasi file (mimes: jpg, jpeg, png, gif, bmp, webp; max 10 MB).
    2. Baca gambar, koreksi orientasi EXIF.
    3. Resize (scale down) ke lebar maksimum.
    4. Encode ke WebP dengan kualitas dari config.
    5. Simpan ke disk (`public`/`s3`) dengan nama unik, lalu kembalikan path.
- **Konfigurasi** (`config/image.php` atau `.env`):
    - `IMAGE_WEBP_QUALITY=80`
    - `IMAGE_MAX_WIDTH=1920`
    - `IMAGE_MAX_UPLOAD_KB=10240`
- **Titik integrasi:** semua controller/form admin memanggil service yang sama. Jika memakai Filament, gunakan hook `saveUploadedFileUsing` pada komponen `FileUpload`, atau buat custom component/trait yang dipakai ulang di semua form.
- **Penyimpanan di database:** simpan path WebP hasil konversi; kolom yang sudah ada tidak perlu diubah.

## 9. Alur Pengguna

1. Admin memilih gambar (mis. `foto.jpg`, 4 MB) pada form.
2. Admin menekan simpan/upload.
3. Sistem memvalidasi, mengonversi ke WebP, mengompres, dan menyimpan.
4. Admin melihat pratinjau gambar hasil dan pesan sukses. Admin tidak perlu melakukan langkah tambahan.

**Skenario error:** file bukan gambar, file melebihi batas, atau gambar korup → muncul pesan error yang jelas dan tidak ada file yang tersimpan.

## 10. Fase & Rencana Rilis

| Fase         | Cakupan                                                                                      |
| ------------ | -------------------------------------------------------------------------------------------- |
| Fase 1 (MVP) | Service `ImageOptimizer`, integrasi di semua form upload admin, config kualitas & dimensi    |
| Fase 2       | Artisan command untuk mengonversi gambar lama secara massal (dengan backup sebelum eksekusi) |
| Fase 3       | Opsional: varian ukuran (thumbnail/medium), proses lewat queue                               |

## 11. Kriteria Penerimaan

- [ ] Upload JPG, PNG, dan WebP dari admin menghasilkan file `.webp` di storage.
- [ ] Ukuran hasil rata-rata minimal 60% lebih kecil dari file asli (diuji pada sampel foto 3–5 MB).
- [ ] Lebar gambar tidak melebihi batas maksimum dan gambar kecil tidak diperbesar.
- [ ] Transparansi PNG tetap terjaga.
- [ ] Foto HP dengan orientasi EXIF tampil tegak, dan metadata GPS tidak ada pada hasil.
- [ ] File non-gambar atau file melebihi batas ditolak dengan pesan yang jelas.
- [ ] Perubahan nilai kualitas di config berpengaruh pada hasil tanpa mengubah kode.
- [ ] Semua form upload admin memakai service yang sama.

## 12. Risiko & Mitigasi

| Risiko                                               | Mitigasi                                                                           |
| ---------------------------------------------------- | ---------------------------------------------------------------------------------- |
| Server tidak mendukung WebP                          | Cek dukungan saat deploy; sediakan health check dan dokumentasi persyaratan server |
| Kehabisan memori pada gambar sangat besar            | Batasi ukuran upload, naikkan `memory_limit` bila perlu, atau gunakan queue        |
| Kualitas terlalu turun                               | Kualitas dapat diatur lewat config dan diuji pada sampel nyata                     |
| Gambar lama masih berformat besar                    | Ditangani pada Fase 2                                                              |
| Tampilan di email/aplikasi lama tidak mendukung WebP | Sediakan varian JPG khusus bila dibutuhkan                                         |

## 13. Pertanyaan Terbuka

- Berapa lebar maksimum yang cocok untuk tiap jenis gambar (banner, thumbnail, galeri)?
- Apakah storage memakai disk lokal atau S3/object storage?
- Apakah perlu menyimpan file asli untuk keperluan tertentu (mis. cetak)?
- Apakah gambar lama perlu dikonversi massal?
