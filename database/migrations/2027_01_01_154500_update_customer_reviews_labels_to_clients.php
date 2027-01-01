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
        DB::table('page_heroes')
            ->where('page_key', 'customer-reviews')
            ->where('page_name', 'Customer Reviews')
            ->update([
                'page_name' => 'Clients',
                'updated_at' => now(),
            ]);

        DB::table('seo_settings')
            ->where('page_key', 'customer-reviews')
            ->where('page_name', 'Customer Reviews')
            ->update([
                'page_name' => 'Clients',
                'updated_at' => now(),
            ]);

        DB::table('seo_settings')
            ->where('page_key', 'customer-reviews')
            ->where('meta_title', 'Customer Reviews')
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
        DB::table('page_heroes')
            ->where('page_key', 'customer-reviews')
            ->where('page_name', 'Clients')
            ->update([
                'page_name' => 'Customer Reviews',
                'updated_at' => now(),
            ]);

        DB::table('seo_settings')
            ->where('page_key', 'customer-reviews')
            ->where('page_name', 'Clients')
            ->update([
                'page_name' => 'Customer Reviews',
                'updated_at' => now(),
            ]);

        DB::table('seo_settings')
            ->where('page_key', 'customer-reviews')
            ->where('meta_title', 'Clients')
            ->update([
                'meta_title' => 'Customer Reviews',
                'updated_at' => now(),
            ]);
    }
};
