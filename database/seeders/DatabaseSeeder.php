<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $categories = $this->seedCategories();
        $this->seedProducts($categories);
        $this->seedCertifications();
        $this->seedSettings();
    }

    private function seedUsers(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@phalosari.co.id'],
            [
                'name' => 'Administrator Utama',
                'password' => Hash::make('Phalosari#2026!'),
                'role' => 'super_admin',
                'is_active' => true,
                'phone' => '081134567890',
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'marketing@phalosari.co.id'],
            [
                'name' => 'Tim Marketing & QAQC',
                'password' => Hash::make('Phalosari#2026!'),
                'role' => 'editor',
                'is_active' => true,
                'phone' => '081134567891',
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'sales@phalosari.co.id'],
            [
                'name' => 'Tim Sales',
                'password' => Hash::make('Phalosari#2026!'),
                'role' => 'sales',
                'is_active' => true,
                'phone' => '081134567892',
                'email_verified_at' => now(),
            ],
        );
    }

    /**
     * @return array<string, ProductCategory>
     */
    private function seedCategories(): array
    {
        $items = [
            [
                'name' => 'Karkas',
                'slug' => 'karkas',
                'subtitle' => 'Karkas Broiler & Ayam Utuh',
                'description' => 'Karkas ayam broiler utuh yang sudah dibersihkan dari bulu, darah, dan jeroan, tanpa kepala dan ceker, serta ayam broiler utuh dengan kepala, leher, dan ceker masih utuh dan menyatu dengan badan.',
                'subcategory_descriptions' => [
                    'Karkas Broiler' => 'Karkas ayam broiler utuh hasil pemotongan yang sudah dibersihkan dari bulu, darah, dan jeroan, serta tanpa kepala dan ceker.',
                    'Ayam Utuh' => 'Ayam broiler utuh hasil pemotongan, sudah dibersihkan dari bulu, darah, dan jeroan. Kepala, leher, dan ceker masih utuh dan menyatu dengan badan.',
                ],
                'image' => null,
                'storage_summary' => null,
                'weight_range_summary' => '0,4 Kg – 2,5 Kg ke atas',
                'sort_order' => 1,
                'meta_title' => 'Karkas — PT. Phalosari Unggul Jaya',
                'meta_description' => 'Karkas ayam broiler dan ayam utuh hasil pemotongan yang bersih dan higienis, tersedia dalam berat 0,4 Kg – 2,5 Kg ke atas.',
            ],
            [
                'name' => 'Boneless',
                'slug' => 'boneless',
                'subtitle' => 'Daging Dada, Paha & Ceker Tanpa Tulang',
                'description' => 'Aneka daging ayam pilihan tanpa tulang: dada dan paha yang padat, empuk, juicy, dan gurih, serta ceker premium yang kenyal dan lembut, diproses higienis.',
                'subcategory_descriptions' => [
                    'Boneless Dada' => 'Daging dada ayam pilihan tanpa tulang, padat, dan rendah lemak.',
                    'Boneless Paha' => 'Daging paha ayam pilihan tanpa tulang, empuk, juicy, dan gurih.',
                    'Boneless Ceker Premium' => 'Ceker ayam pilihan tanpa tulang, bertekstur kenyal dan lembut, diproses higienis.',
                ],
                'image' => null,
                'storage_summary' => null,
                'weight_range_summary' => '± 1 Kg / kemasan',
                'sort_order' => 2,
                'meta_title' => 'Boneless — PT. Phalosari Unggul Jaya',
                'meta_description' => 'Aneka daging ayam pilihan tanpa tulang: dada, paha, dan ceker premium dalam kemasan ± 1 Kg.',
            ],
            [
                'name' => 'Parting',
                'slug' => 'parting',
                'subtitle' => 'Potongan Karkas Utuh, Paha & Dada',
                'description' => 'Pilihan potongan karkas utuh (AP 4, AP 10, AP 18, AP 22) serta potongan paha dan dada yang bersih dan higienis.',
                'image' => null,
                'storage_summary' => null,
                'weight_range_summary' => 'AP 4–22, Paha & Dada',
                'sort_order' => 3,
                'meta_title' => 'Parting — PT. Phalosari Unggul Jaya',
                'meta_description' => 'Potongan karkas utuh AP 4, AP 10, AP 18, AP 22 serta potongan paha utuh, paha atas, paha bawah, dan dada utuh.',
            ],
            [
                'name' => 'MDM (Mechanically Deboned Meat)',
                'slug' => 'mdm',
                'subtitle' => 'Pasta Daging Halus',
                'description' => 'Daging berbentuk pasta halus yang diperoleh dari sisa daging pada tulang menggunakan mesin bertekanan tinggi.',
                'image' => null,
                'storage_summary' => null,
                'weight_range_summary' => '± 2 Kg / ± 5 Kg',
                'sort_order' => 4,
                'meta_title' => 'MDM (Mechanically Deboned Meat) — PT. Phalosari Unggul Jaya',
                'meta_description' => 'MDM Diva dan MDM Permata berbentuk pasta daging halus dalam pilihan kemasan ± 2 Kg / ± 5 Kg.',
            ],
            [
                'name' => 'Sampingan',
                'slug' => 'sampingan',
                'subtitle' => 'Jeroan, Ceker, Sayap, Kulit, Lemak & Tunggir',
                'description' => 'Produk sampingan ayam bersih dan higienis meliputi hati, ampela, jantung, ceker, sayap, kulit, lemak, dan tunggir.',
                'image' => null,
                'storage_summary' => null,
                'weight_range_summary' => '± 1 Kg / kemasan',
                'sort_order' => 5,
                'meta_title' => 'Sampingan — PT. Phalosari Unggul Jaya',
                'meta_description' => 'Hati, ampela, jantung, ceker, sayap, kulit, lemak, dan tunggir ayam bersih dan higienis kemasan ± 1 Kg.',
            ],
        ];

        $slugs = array_column($items, 'slug');
        ProductCategory::query()->whereNotIn('slug', $slugs)->delete();

        $map = [];
        foreach ($items as $item) {
            $category = ProductCategory::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['is_active' => true],
            );
            $map[$item['slug']] = $category;
        }

        return $map;
    }

    /**
     * @param  array<string, ProductCategory>  $categories
     */
    private function seedProducts(array $categories): void
    {
        $products = [
            // 1. Karkas — Karkas Broiler
            [
                'category' => 'karkas',
                'name' => 'SP (Karkas Reguler)',
                'slug' => 'sp-karkas-reguler',
                'sku' => 'SP',
                'short_description' => 'Ayam broiler bersih dan higienis, siap diolah.',
                'description' => 'Karkas ayam broiler utuh hasil pemotongan yang sudah dibersihkan dari bulu, darah, dan jeroan, serta tanpa kepala dan ceker. Ayam broiler bersih dan higienis, siap diolah.',
                'weight_per_pcs' => '0,4 Kg – 2,5 Kg',
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Karkas Broiler',
                    'Kisaran Berat' => '0,4 Kg – 2,5 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => true,
            ],
            [
                'category' => 'karkas',
                'name' => 'SR (Karkas Premium)',
                'slug' => 'sr-karkas-premium',
                'sku' => 'SR',
                'short_description' => 'Karkas ayam broiler pilihan dengan standar seleksi lebih ketat, bersih dan higienis, siap diolah.',
                'description' => 'Karkas ayam broiler utuh hasil pemotongan yang sudah dibersihkan dari bulu, darah, dan jeroan, serta tanpa kepala dan ceker. Karkas ayam broiler pilihan dengan standar seleksi lebih ketat, bersih dan higienis, siap diolah.',
                'weight_per_pcs' => '0,4 Kg – 2,5 Kg',
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Karkas Broiler',
                    'Kisaran Berat' => '0,4 Kg – 2,5 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'karkas',
                'name' => 'SP 2.5 UP (Karkas Reguler)',
                'slug' => 'sp-25-up-karkas-reguler',
                'sku' => 'SP 2.5 UP',
                'short_description' => 'Karkas ayam broiler utuh ukuran besar.',
                'description' => 'Karkas ayam broiler utuh hasil pemotongan yang sudah dibersihkan dari bulu, darah, dan jeroan, serta tanpa kepala dan ceker. Karkas ayam broiler utuh ukuran besar.',
                'weight_per_pcs' => '2,5 Kg ke atas',
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Karkas Broiler',
                    'Kisaran Berat' => '2,5 Kg ke atas',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 1. Karkas — Ayam Utuh
            [
                'category' => 'karkas',
                'name' => 'Ayam Utuh',
                'slug' => 'ayam-utuh',
                'sku' => null,
                'short_description' => 'Tersedia dalam berbagai ukuran dari yang terkecil hingga terbesar.',
                'description' => 'Ayam broiler utuh hasil pemotongan, sudah dibersihkan dari bulu, darah, dan jeroan. Kepala, leher, dan ceker masih utuh dan menyatu dengan badan.',
                'weight_per_pcs' => '0,4 Kg – 2,5 Kg ke atas',
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Ayam Utuh',
                    'Kisaran Berat' => '0,4 Kg – 2,5 Kg ke atas',
                ],
                'thumbnail' => null,
                'is_featured' => true,
            ],

            // 3. Produk Boneless — Dada, Paha & Ceker Premium
            [
                'category' => 'boneless',
                'name' => 'Skinless Boneless Breast (SBB SB)',
                'slug' => 'skinless-boneless-breast-sbb-sb',
                'sku' => 'SBB SB',
                'short_description' => 'Dada tanpa kulit, tanpa tulang, ukuran besar.',
                'description' => 'Daging dada ayam pilihan tanpa tulang, padat, dan rendah lemak. Dada tanpa kulit, tanpa tulang, ukuran besar.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Dada',
                    'Kode' => 'SBB SB',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => true,
            ],
            [
                'category' => 'boneless',
                'name' => 'Skinless Boneless Breast (SBB SK)',
                'slug' => 'skinless-boneless-breast-sbb-sk',
                'sku' => 'SBB SK',
                'short_description' => 'Dada tanpa kulit, tanpa tulang, ukuran kecil.',
                'description' => 'Daging dada ayam pilihan tanpa tulang, padat, dan rendah lemak. Dada tanpa kulit, tanpa tulang, ukuran kecil.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Dada',
                    'Kode' => 'SBB SK',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'boneless',
                'name' => 'Skin On Boneless Breast',
                'slug' => 'skin-on-boneless-breast-sobb',
                'sku' => 'SOBB',
                'short_description' => 'Dada dengan kulit, tanpa tulang.',
                'description' => 'Daging dada ayam pilihan tanpa tulang, padat, dan rendah lemak. Dada dengan kulit, tanpa tulang.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Dada',
                    'Kode' => 'SOBB',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'boneless',
                'name' => 'SBB Dice',
                'slug' => 'sbb-dice',
                'sku' => 'SBB Dice',
                'short_description' => 'Dada tanpa kulit, tanpa tulang, potongan dadu.',
                'description' => 'Daging dada ayam pilihan tanpa tulang, padat, dan rendah lemak. Dada tanpa kulit, tanpa tulang, potongan dadu.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Dada',
                    'Kode' => 'SBB Dice',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'boneless',
                'name' => 'SBB Slice',
                'slug' => 'sbb-slice',
                'sku' => 'SBB Slice',
                'short_description' => 'Dada tanpa kulit, tanpa tulang, potongan iris tipis.',
                'description' => 'Daging dada ayam pilihan tanpa tulang, padat, dan rendah lemak. Dada tanpa kulit, tanpa tulang, potongan iris tipis.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Dada',
                    'Kode' => 'SBB Slice',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'boneless',
                'name' => 'SBB Fille',
                'slug' => 'sbb-fille',
                'sku' => 'SBB Fille',
                'short_description' => 'Dada tanpa kulit, tanpa tulang, potongan memanjang dari dada.',
                'description' => 'Daging dada ayam pilihan tanpa tulang, padat, dan rendah lemak. Dada tanpa kulit, tanpa tulang, potongan memanjang dari dada.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Dada',
                    'Kode' => 'SBB Fille',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 3. Produk Boneless — Paha
            [
                'category' => 'boneless',
                'name' => 'Skinless Boneless Leg (SBL SB)',
                'slug' => 'skinless-boneless-leg-sbl-sb',
                'sku' => 'SBL SB',
                'short_description' => 'Paha tanpa kulit, tanpa tulang, ukuran besar.',
                'description' => 'Daging paha ayam pilihan tanpa tulang, empuk, juicy, dan gurih. Paha tanpa kulit, tanpa tulang, ukuran besar.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Paha',
                    'Kode' => 'SBL SB',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => true,
            ],
            [
                'category' => 'boneless',
                'name' => 'Skinless Boneless Leg (SBL SK)',
                'slug' => 'skinless-boneless-leg-sbl-sk',
                'sku' => 'SBL SK',
                'short_description' => 'Paha tanpa kulit, tanpa tulang, ukuran kecil.',
                'description' => 'Daging paha ayam pilihan tanpa tulang, empuk, juicy, dan gurih. Paha tanpa kulit, tanpa tulang, ukuran kecil.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Paha',
                    'Kode' => 'SBL SK',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'boneless',
                'name' => 'Skin On Boneless Leg',
                'slug' => 'skin-on-boneless-leg-sobl',
                'sku' => 'SOBL',
                'short_description' => 'Paha dengan kulit, tanpa tulang.',
                'description' => 'Daging paha ayam pilihan tanpa tulang, empuk, juicy, dan gurih. Paha dengan kulit, tanpa tulang.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Paha',
                    'Kode' => 'SOBL',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 3. Produk Boneless — Ceker Premium
            [
                'category' => 'boneless',
                'name' => 'Boneless Ceker Premium',
                'slug' => 'boneless-ceker-premium',
                'sku' => null,
                'short_description' => 'Ceker ayam pilihan tanpa tulang, tekstur kenyal dan lembut, higienis.',
                'description' => 'Ceker ayam pilihan tanpa tulang, bertekstur kenyal dan lembut, diproses higienis.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Boneless Ceker Premium',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 4. Produk Parting — Potongan Karkas Utuh
            [
                'category' => 'parting',
                'name' => 'AP 4',
                'slug' => 'ap-4',
                'sku' => 'AP 4',
                'short_description' => 'Ayam potong 4 bagian per ekor.',
                'description' => 'Potongan karkas utuh: ayam potong 4 bagian per ekor.',
                'weight_per_pcs' => null,
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Potongan Karkas Utuh',
                    'Kode Produk' => 'AP 4',
                ],
                'thumbnail' => null,
                'is_featured' => true,
            ],
            [
                'category' => 'parting',
                'name' => 'AP 10',
                'slug' => 'ap-10',
                'sku' => 'AP 10',
                'short_description' => 'Ayam potong 10 bagian per ekor.',
                'description' => 'Potongan karkas utuh: ayam potong 10 bagian per ekor.',
                'weight_per_pcs' => null,
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Potongan Karkas Utuh',
                    'Kode Produk' => 'AP 10',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'parting',
                'name' => 'AP 18',
                'slug' => 'ap-18',
                'sku' => 'AP 18',
                'short_description' => 'Ayam potong 18 bagian per ekor.',
                'description' => 'Potongan karkas utuh: ayam potong 18 bagian per ekor.',
                'weight_per_pcs' => null,
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Potongan Karkas Utuh',
                    'Kode Produk' => 'AP 18',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'parting',
                'name' => 'AP 22',
                'slug' => 'ap-22',
                'sku' => 'AP 22',
                'short_description' => 'Ayam potong 22 bagian per ekor.',
                'description' => 'Potongan karkas utuh: ayam potong 22 bagian per ekor.',
                'weight_per_pcs' => null,
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Potongan Karkas Utuh',
                    'Kode Produk' => 'AP 22',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 4. Produk Parting — Potongan Paha & Dada
            [
                'category' => 'parting',
                'name' => 'Paha Utuh',
                'slug' => 'paha-utuh',
                'sku' => null,
                'short_description' => 'Paha ayam utuh (paha atas + bawah menyatu).',
                'description' => 'Potongan paha & dada: paha ayam utuh (paha atas + bawah menyatu).',
                'weight_per_pcs' => null,
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Potongan Paha & Dada',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'parting',
                'name' => 'Paha Atas',
                'slug' => 'paha-atas',
                'sku' => null,
                'short_description' => 'Bagian paha dari pangkal hingga sendi lutut, bersih dan higienis.',
                'description' => 'Potongan paha & dada: bagian paha dari pangkal hingga sendi lutut, bersih dan higienis.',
                'weight_per_pcs' => null,
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Potongan Paha & Dada',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'parting',
                'name' => 'Paha Bawah',
                'slug' => 'paha-bawah',
                'sku' => null,
                'short_description' => 'Bagian paha dari sendi lutut hingga pergelangan, bersih dan higienis.',
                'description' => 'Potongan paha & dada: bagian paha dari sendi lutut hingga pergelangan, bersih dan higienis.',
                'weight_per_pcs' => null,
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Potongan Paha & Dada',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'parting',
                'name' => 'Dada Utuh',
                'slug' => 'dada-utuh',
                'sku' => null,
                'short_description' => 'Bagian dada ayam utuh, bersih dan higienis.',
                'description' => 'Potongan paha & dada: bagian dada ayam utuh, bersih dan higienis.',
                'weight_per_pcs' => null,
                'packaging' => null,
                'specifications' => [
                    'Subkategori' => 'Potongan Paha & Dada',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 5. MDM (Mechanically Deboned Meat)
            [
                'category' => 'mdm',
                'name' => 'MDM Diva',
                'slug' => 'mdm-diva',
                'sku' => null,
                'short_description' => 'Pasta daging halus yang diperoleh dari sisa daging pada tulang menggunakan mesin bertekanan tinggi.',
                'description' => 'Daging berbentuk pasta halus yang diperoleh dari sisa daging pada tulang menggunakan mesin bertekanan tinggi. Tersedia pilihan berat kemasan ± 2 Kg / ± 5 Kg.',
                'weight_per_pcs' => '± 2 Kg / ± 5 Kg',
                'packaging' => '± 2 Kg / ± 5 Kg',
                'specifications' => [
                    'Bentuk Produk' => 'Pasta daging halus',
                    'Pilihan Berat Kemasan' => '± 2 Kg / ± 5 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => true,
            ],
            [
                'category' => 'mdm',
                'name' => 'MDM Permata',
                'slug' => 'mdm-permata',
                'sku' => null,
                'short_description' => 'Pasta daging halus yang diperoleh dari sisa daging pada tulang menggunakan mesin bertekanan tinggi.',
                'description' => 'Daging berbentuk pasta halus yang diperoleh dari sisa daging pada tulang menggunakan mesin bertekanan tinggi. Tersedia pilihan berat kemasan ± 2 Kg / ± 5 Kg.',
                'weight_per_pcs' => '± 2 Kg / ± 5 Kg',
                'packaging' => '± 2 Kg / ± 5 Kg',
                'specifications' => [
                    'Bentuk Produk' => 'Pasta daging halus',
                    'Pilihan Berat Kemasan' => '± 2 Kg / ± 5 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 6. Produk Sampingan — Hati, Ampela & Jantung
            [
                'category' => 'sampingan',
                'name' => 'Ampela Bersih',
                'slug' => 'ampela-bersih',
                'sku' => null,
                'short_description' => 'Ampela ayam yang sudah dibersihkan, bertekstur kenyal.',
                'description' => 'Ampela ayam yang sudah dibersihkan, bertekstur kenyal.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Hati, Ampela & Jantung',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'Jantung',
                'slug' => 'jantung',
                'sku' => null,
                'short_description' => 'Jantung ayam segar yang sudah dibersihkan, bertekstur kenyal.',
                'description' => 'Jantung ayam segar yang sudah dibersihkan, bertekstur kenyal.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Hati, Ampela & Jantung',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'HJA Bersih',
                'slug' => 'hja-bersih',
                'sku' => null,
                'short_description' => 'Hati, jantung, dan ampela ayam yang sudah dibersihkan.',
                'description' => 'Hati, jantung, dan ampela ayam yang sudah dibersihkan.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Hati, Ampela & Jantung',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'Hati Bersih',
                'slug' => 'hati-bersih',
                'sku' => null,
                'short_description' => 'Hati ayam segar yang sudah dibersihkan, bertekstur lembut.',
                'description' => 'Hati ayam segar yang sudah dibersihkan, bertekstur lembut.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Hati, Ampela & Jantung',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 6. Produk Sampingan — Ceker
            [
                'category' => 'sampingan',
                'name' => 'CBSB A',
                'slug' => 'cbsb-a',
                'sku' => 'CBSB A',
                'short_description' => 'Ceker Bersih Grade A, size besar.',
                'description' => 'Ceker Bersih Grade A ukuran size besar.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Ceker',
                    'Kode Produk' => 'CBSB A',
                    'Ukuran' => 'Size besar',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'CBSK A',
                'slug' => 'cbsk-a',
                'sku' => 'CBSK A',
                'short_description' => 'Ceker Bersih Grade A, size kecil.',
                'description' => 'Ceker Bersih Grade A ukuran size kecil.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Ceker',
                    'Kode Produk' => 'CBSK A',
                    'Ukuran' => 'Size kecil',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'CBTK SB',
                'slug' => 'cbtk-sb',
                'sku' => 'CBTK SB',
                'short_description' => 'Ceker Bersih Tanpa Kuku, size besar.',
                'description' => 'Ceker Bersih Tanpa Kuku ukuran size besar.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Ceker',
                    'Kode Produk' => 'CBTK SB',
                    'Ukuran' => 'Size besar',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'CBTK SK',
                'slug' => 'cbtk-sk',
                'sku' => 'CBTK SK',
                'short_description' => 'Ceker Bersih Tanpa Kuku, size kecil.',
                'description' => 'Ceker Bersih Tanpa Kuku ukuran size kecil.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Ceker',
                    'Kode Produk' => 'CBTK SK',
                    'Ukuran' => 'Size kecil',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 6. Produk Sampingan — Sayap
            [
                'category' => 'sampingan',
                'name' => 'Sayap SB',
                'slug' => 'sayap-sb',
                'sku' => 'Sayap SB',
                'short_description' => 'Sayap ayam utuh bersih dan higienis, ukuran besar.',
                'description' => 'Sayap ayam utuh bersih dan higienis, ukuran besar.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Sayap',
                    'Ukuran' => 'Ukuran besar',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'Sayap SK',
                'slug' => 'sayap-sk',
                'sku' => 'Sayap SK',
                'short_description' => 'Sayap ayam utuh bersih dan higienis, ukuran kecil.',
                'description' => 'Sayap ayam utuh bersih dan higienis, ukuran kecil.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Sayap',
                    'Ukuran' => 'Ukuran kecil',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'Sayap SSB',
                'slug' => 'sayap-ssb',
                'sku' => 'Sayap SSB',
                'short_description' => 'Sayap ayam utuh bersih dan higienis, ukuran super besar.',
                'description' => 'Sayap ayam utuh bersih dan higienis, ukuran super besar.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Sayap',
                    'Ukuran' => 'Ukuran super besar',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'Stick Wing',
                'slug' => 'stick-wing',
                'sku' => 'Stick Wing',
                'short_description' => 'Bagian pangkal sayap ayam, bersih dan higienis.',
                'description' => 'Bagian pangkal sayap ayam, bersih dan higienis.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Sayap',
                    'Ukuran' => 'Standar',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'Middle Wing',
                'slug' => 'middle-wing',
                'sku' => 'Middle Wing',
                'short_description' => 'Bagian tengah sayap ayam, bersih dan higienis.',
                'description' => 'Bagian tengah sayap ayam, bersih dan higienis.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Sayap',
                    'Ukuran' => 'Standar',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],

            // 6. Produk Sampingan — Kulit, Lemak & Tunggir
            [
                'category' => 'sampingan',
                'name' => 'Kulit',
                'slug' => 'kulit',
                'sku' => null,
                'short_description' => 'Kulit ayam hasil pemisahan dari daging, bersih dan higienis.',
                'description' => 'Kulit ayam hasil pemisahan dari daging, bersih dan higienis.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Kulit, Lemak & Tunggir',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'Lemak',
                'slug' => 'lemak',
                'sku' => null,
                'short_description' => 'Lemak ayam hasil pemisahan dari karkas, bersih dan higienis.',
                'description' => 'Lemak ayam hasil pemisahan dari karkas, bersih dan higienis.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Kulit, Lemak & Tunggir',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
            [
                'category' => 'sampingan',
                'name' => 'Tunggir',
                'slug' => 'tunggir',
                'sku' => null,
                'short_description' => 'Bagian pangkal ekor ayam, bersih dan higienis.',
                'description' => 'Bagian pangkal ekor ayam, bersih dan higienis.',
                'weight_per_pcs' => '± 1 Kg',
                'packaging' => '± 1 Kg',
                'specifications' => [
                    'Subkategori' => 'Kulit, Lemak & Tunggir',
                    'Berat Kemasan' => '± 1 Kg',
                ],
                'thumbnail' => null,
                'is_featured' => false,
            ],
        ];

        $slugs = array_column($products, 'slug');
        Product::query()->whereNotIn('slug', $slugs)->delete();

        foreach ($products as $index => $item) {
            $category = $categories[$item['category']];
            unset($item['category']);

            Product::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + [
                    'product_category_id' => $category->id,
                    'storage_condition' => null,
                    'storage_type' => 'chilled_frozen',
                    'shelf_life' => null,
                    'minimum_order' => null,
                    'applications' => null,
                    'sort_order' => $index + 1,
                    'is_published' => true,
                    'meta_title' => $item['name'].' — PT. Phalosari Unggul Jaya',
                    'meta_description' => $item['short_description'],
                ],
            );
        }
    }

    private function seedCertifications(): void
    {
        $items = [
            [
                'title' => 'Halal Indonesia',
                'issuer' => 'BPJPH Kementerian Agama RI',
                'certificate_number' => 'ID35320000001170220',
                'issued_at' => null,
                'valid_until' => null,
                'is_lifetime' => true,
                'scope' => null,
                'description' => 'Label halal nasional. Proses penyembelihan dan pemisahan jeroan dilakukan sesuai ketentuan halal, didukung Sistem Jaminan Halal perusahaan.',
                'logo_path' => 'images/sertifikat/halal.png',
                'document_path' => 'documents/sertifikat-halal-indonesia.pdf',
                'sort_order' => 1,
            ],
            [
                'title' => 'ISO 9001:2015',
                'issuer' => 'Lembaga Sertifikasi Internasional Terakreditasi',
                'certificate_number' => '27845-QMS-001',
                'issued_at' => '2026-10-26',
                'valid_until' => '2029-09-30',
                'is_lifetime' => false,
                'scope' => null,
                'description' => 'Standar sistem manajemen mutu internasional. Menunjukkan proses produksi dikelola dan didokumentasikan secara konsisten.',
                'logo_path' => 'images/sertifikat/iso.png',
                'document_path' => 'documents/sertifikat-iso-9001.pdf',
                'sort_order' => 2,
            ],
            [
                'title' => 'NKV RPH-U 3517150-023 dan 3517150-010',
                'issuer' => 'Dinas Peternakan & Kementerian Pertanian RI',
                'certificate_number' => '-',
                'issued_at' => null,
                'valid_until' => null,
                'is_lifetime' => false,
                'scope' => null,
                'description' => 'RPH-U adalah Rumah Potong Hewan Unggas. Kedua nomor NKV ini menjadi bukti pemenuhan persyaratan higiene dan sanitasi.',
                'logo_path' => 'images/sertifikat/nkv.png',
                'document_path' => 'documents/sertifikat-nkv-rph-u.pdf',
                'sort_order' => 3,
            ],
        ];

        Certification::query()->whereNotIn('sort_order', array_column($items, 'sort_order'))->delete();

        foreach ($items as $item) {
            Certification::query()->updateOrCreate(
                ['sort_order' => $item['sort_order']],
                $item + ['is_published' => true],
            );
        }
    }

    private function seedSettings(): void
    {
        $settings = [
            ['key' => 'company_name', 'group' => 'general', 'label' => 'Nama Perusahaan', 'type' => 'text', 'value' => 'PT. Phalosari Unggul Jaya'],
            ['key' => 'company_tagline', 'group' => 'general', 'label' => 'Tagline Perusahaan', 'type' => 'text', 'value' => 'Rumah Potong Ayam Modern Bersertifikat Halal Indonesia, NKV & ISO 9001:2015'],
            ['key' => 'catalog_pdf', 'group' => 'general', 'label' => 'File Katalog PDF', 'type' => 'file', 'value' => null],
            ['key' => 'maintenance_mode', 'group' => 'general', 'label' => 'Mode Pemeliharaan (Maintenance)', 'type' => 'boolean', 'value' => '0'],
            ['key' => 'hero_title', 'group' => 'banner', 'label' => 'Judul Utama Hero Beranda', 'type' => 'textarea', 'value' => 'Pasokan Daging Ayam Higienis & Terkalibrasi untuk Industri Kuliner & Pengolahan'],
            ['key' => 'hero_subtitle', 'group' => 'banner', 'label' => 'Subjudul Hero Beranda', 'type' => 'textarea', 'value' => 'Dari karkas utuh, ayam parting presisi, boneless bersih, hingga MDM standar pabrik—diproses dalam rantai dingin terkendali dan diawasi QAQC ketat.'],
            ['key' => 'announcement_banner', 'group' => 'banner', 'label' => 'Teks Pengumuman Atas (Opsional)', 'type' => 'text', 'value' => 'Kapasitas suplai harian siap untuk kontrak restoran, katering, UMKM, dan pabrik olahan.'],
            ['key' => 'stat_daily_capacity', 'group' => 'general', 'label' => 'Statistik Kapasitas Pemotongan', 'type' => 'text', 'value' => '±35.000 Ekor/Hari'],
            ['key' => 'stat_abf_rooms', 'group' => 'general', 'label' => 'Status Fasilitas ABF (Air Blast Freezer)', 'type' => 'text', 'value' => 'Tersedia'],
            ['key' => 'stat_cold_storage', 'group' => 'general', 'label' => 'Statistik Kapasitas Cold Storage', 'type' => 'text', 'value' => '±1.000 Ton'],
            ['key' => 'stat_business_partners', 'group' => 'general', 'label' => 'Statistik Mitra Bisnis Aktif', 'type' => 'text', 'value' => '180+ Mitra Bisnis'],
            ['key' => 'contact_address', 'group' => 'contact', 'label' => 'Alamat Pabrik & Kantor', 'type' => 'textarea', 'value' => "Unit 1: Jln. Sumojoyo Prawiro no.11, Ngledok, Mojokrapak, Kec. Tembelang, Kabupaten Jombang, Jawa Timur 61452\nUnit 2: Jln. Mojokrapal 1A, Ngledok, Mojokrapak, Kec. Tembelang, Kabupaten Jombang, Jawa Timur 61452\nGudang Pabrik: Plosogeneng, Kec. Jombang, Kabupaten Jombang, Jawa Timur 61419"],
            ['key' => 'contact_whatsapp', 'group' => 'contact', 'label' => 'Nomor WhatsApp Utama', 'type' => 'text', 'value' => '628588888888'],
            ['key' => 'contact_whatsapp_contacts', 'group' => 'contact', 'label' => 'Daftar Kontak WhatsApp Resmi (Footer & Halaman Kontak)', 'type' => 'textarea', 'value' => 'CS PT. Phalosari Unggul Jaya: 6285-8888-8888'],
            ['key' => 'contact_sales_contacts', 'group' => 'contact', 'label' => 'Daftar Kontak Sales (Halaman Kontak)', 'type' => 'textarea', 'value' => "Pak Azman - Surabaya: 62813-3046-3217\nPak Rio - Surabaya: 62821-3141-8833\nPak Yudi - Krian: 62813-5990-4377"],
            ['key' => 'contact_email', 'group' => 'contact', 'label' => 'Email Resmi Sales', 'type' => 'text', 'value' => 'sales@phalosari.co.id'],
            ['key' => 'contact_hours', 'group' => 'contact', 'label' => 'Jam Operasional', 'type' => 'text', 'value' => 'Senin - Sabtu, 07.00 - 16.00 WIB (Pengiriman Cold-Chain 24 Jam Terjadwal)'],
            ['key' => 'maps_embed_url', 'group' => 'contact', 'label' => 'URL Embed Peta', 'type' => 'text', 'value' => 'https://www.google.com/maps?q=PT.%20Phalosari%20Unggul%20Jaya%2C%20Ngledok%2C%20Mojokrapak%2C%20Tembelang%2C%20Jombang&z=14&output=embed'],
            ['key' => 'social_instagram', 'group' => 'social', 'label' => 'URL Instagram', 'type' => 'text', 'value' => 'https://instagram.com/phalosari.official'],
            ['key' => 'social_linkedin', 'group' => 'social', 'label' => 'URL LinkedIn', 'type' => 'text', 'value' => 'https://linkedin.com/company/pt-phalosari-unggul-jaya'],
            ['key' => 'social_facebook', 'group' => 'social', 'label' => 'URL Facebook', 'type' => 'text', 'value' => 'https://facebook.com/phalosariungguljaya'],
            ['key' => 'social_tiktok', 'group' => 'social', 'label' => 'URL TikTok', 'type' => 'text', 'value' => 'https://www.tiktok.com/@phalosari.official'],
            ['key' => 'seo_default_title', 'group' => 'seo', 'label' => 'Meta Title Default', 'type' => 'text', 'value' => 'PT. Phalosari Unggul Jaya - Sehat · Higienis · Halal'],
            ['key' => 'seo_default_description', 'group' => 'seo', 'label' => 'Meta Description Default', 'type' => 'textarea', 'value' => 'Supplier daging ayam halal bersertifikat NKV dan ISO 9001:2015: karkas utuh, ayam parting, boneless, MDM, dan produk sampingan untuk Horeca dan industri.'],
        ];

        foreach ($settings as $item) {
            Setting::query()->updateOrCreate(['key' => $item['key']], $item);
        }
    }
}
