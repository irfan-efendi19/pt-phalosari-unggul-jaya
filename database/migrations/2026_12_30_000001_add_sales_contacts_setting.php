<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $exists = DB::table('settings')->where('key', 'contact_sales_contacts')->exists();

        if (! $exists) {
            DB::table('settings')->insert([
                'key' => 'contact_sales_contacts',
                'group' => 'contact',
                'label' => 'Daftar Kontak Sales (Halaman Kontak)',
                'type' => 'textarea',
                'value' => "Pak Azman - Surabaya: 62813-3046-3217\nPak Rio - Surabaya: 62821-3141-8833\nPak Yudi - Krian: 62813-5990-4377",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Cache::forget('site_settings_map');
    }

    public function down(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')->where('key', 'contact_sales_contacts')->delete();
        Cache::forget('site_settings_map');
    }
};
