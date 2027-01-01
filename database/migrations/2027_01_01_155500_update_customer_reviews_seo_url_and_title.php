<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('seo_settings')
            ->where('page_key', 'customer-reviews')
            ->where('canonical_url', '/customer-reviews')
            ->update([
                'canonical_url' => '/clients',
                'updated_at' => now(),
            ]);

        DB::table('seo_settings')
            ->where('page_key', 'customer-reviews')
            ->whereIn('meta_title', ['Customer Reviews', 'Customer Reviews1'])
            ->update([
                'meta_title' => 'Clients',
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('seo_settings')
            ->where('page_key', 'customer-reviews')
            ->where('canonical_url', '/clients')
            ->update([
                'canonical_url' => '/customer-reviews',
                'updated_at' => now(),
            ]);
    }
};
