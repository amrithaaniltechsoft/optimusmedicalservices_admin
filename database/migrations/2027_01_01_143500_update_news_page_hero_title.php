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
            ->where('page_key', 'news-and-updates')
            ->whereIn('title', ['News & Updates.', 'News & Updates'])
            ->update([
                'title' => 'News & Achievements',
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('page_heroes')
            ->where('page_key', 'news-and-updates')
            ->where('title', 'News & Achievements')
            ->update([
                'title' => 'News & Updates.',
                'updated_at' => now(),
            ]);
    }
};
