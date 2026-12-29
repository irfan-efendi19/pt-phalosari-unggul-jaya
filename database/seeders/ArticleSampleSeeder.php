<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder data contoh artikel untuk lingkungan lokal/pengujian saja.
 * Tidak dijalankan di produksi dan tidak dipanggil oleh DatabaseSeeder.
 */
class ArticleSampleSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $this->call(CategorySeeder::class);

        $author = User::query()
            ->whereIn('role', ['super_admin', 'editor'])
            ->first()
            ?? User::factory()->create([
                'name' => 'Editor Contoh',
                'email' => 'editor.contoh@example.test',
                'role' => 'editor',
                'is_active' => true,
            ]);

        $categories = Category::query()->pluck('id', 'slug');

        $samples = [
            [
                'category_slug' => 'panduan-produk',
                'title' => '[Contoh] Mengenal Jenis Potongan Ayam di Katalog',
                'slug' => 'contoh-mengenal-jenis-potongan-ayam',
                'excerpt' => 'Artikel contoh mengenai gambaran umum perbedaan karkas, parting, dan boneless. Ganti dengan konten resmi sebelum tayang.',
                'body' => '<p><strong>Catatan:</strong> Ini adalah artikel <em>Contoh</em> untuk keperluan pratinjau tata letak dan alur redaksi.</p><p>Silakan perbarui teks, gambar utama, serta produk terkait melalui portal admin sebelum digunakan di situs publik.</p>',
                'status' => Article::STATUS_PUBLISHED,
                'published_at' => now()->subDays(3),
            ],
            [
                'category_slug' => 'penyimpanan-rantai-dingin',
                'title' => '[Contoh] Catatan Dasar Pengelolaan Rantai Dingin',
                'slug' => 'contoh-catatan-dasar-rantai-dingin',
                'excerpt' => 'Artikel contoh untuk kategori Penyimpanan & Rantai Dingin. Konten ini tidak memuat klaim teknis resmi.',
                'body' => '<p><strong>Catatan:</strong> Ini adalah artikel <em>Contoh</em> untuk pengujian daftar artikel, pencarian, dan halaman detail.</p><p>Isi panduan operasional resmi sesuai SOP internal sebelum dipublikasikan.</p>',
                'status' => Article::STATUS_PUBLISHED,
                'published_at' => now()->subDays(2),
            ],
            [
                'category_slug' => 'berita-perusahaan',
                'title' => '[Contoh] Pengumuman Internal Redaksi Artikel',
                'slug' => 'contoh-pengumuman-internal-redaksi',
                'excerpt' => 'Artikel contoh untuk kategori Berita Perusahaan guna memverifikasi tampilan kartu artikel terbaru di beranda.',
                'body' => '<p><strong>Catatan:</strong> Ini adalah artikel <em>Contoh</em> untuk verifikasi antarmuka publik dan panel admin.</p><p>Hapus atau sunting artikel ini dari portal admin sesuai kebutuhan.</p>',
                'status' => Article::STATUS_PUBLISHED,
                'published_at' => now()->subDay(),
            ],
            [
                'category_slug' => 'ide-menu',
                'title' => '[Contoh] Draf Ide Menu Horeca',
                'slug' => 'contoh-draf-ide-menu-horeca',
                'excerpt' => 'Contoh artikel berstatus draf yang tidak boleh muncul di halaman publik maupun sitemap.',
                'body' => '<p>Artikel contoh berstatus draf.</p>',
                'status' => Article::STATUS_DRAFT,
                'published_at' => null,
            ],
        ];

        foreach ($samples as $sample) {
            $categoryId = $categories[$sample['category_slug']] ?? Category::query()->value('id');
            if (! $categoryId) {
                continue;
            }

            Article::query()->updateOrCreate(
                ['slug' => $sample['slug']],
                [
                    'category_id' => $categoryId,
                    'author_id' => $author->id,
                    'title' => $sample['title'],
                    'excerpt' => $sample['excerpt'],
                    'body' => $sample['body'],
                    'image_alt' => 'Gambar contoh untuk '.$sample['title'],
                    'status' => $sample['status'],
                    'published_at' => $sample['published_at'],
                ],
            );
        }
    }
}
