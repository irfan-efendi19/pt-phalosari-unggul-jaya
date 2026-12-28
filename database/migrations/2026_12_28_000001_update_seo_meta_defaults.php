<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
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

        DB::table('settings')
            ->where('key', 'seo_default_title')
            ->update(['value' => 'PT. Phalosari Unggul Jaya - Sehat · Higienis · Halal']);

        DB::table('settings')
            ->where('key', 'seo_default_description')
            ->update(['value' => 'Supplier daging ayam halal bersertifikat NKV dan ISO 9001:2015: karkas utuh, ayam parting, boneless, MDM, dan produk sampingan untuk Horeca dan industri.']);

        Cache::forget('site_settings_map');

        if (app()->runningInConsole()) {
            Artisan::call('view:clear');
        }
    }

    public function down(): void
    {
        // Data update only; no structural rollback required.
    }
};
