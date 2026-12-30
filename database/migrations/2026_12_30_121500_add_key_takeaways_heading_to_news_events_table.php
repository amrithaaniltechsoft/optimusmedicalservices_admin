<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_events', function (Blueprint $table) {
            $table->string('key_takeaways_heading')->nullable()->after('paragraphs');
        });

        DB::table('news_events')
            ->whereNull('key_takeaways_heading')
            ->update([
                'key_takeaways_heading' => 'What this means for claims verification',
            ]);
    }

    public function down(): void
    {
        Schema::table('news_events', function (Blueprint $table) {
            $table->dropColumn('key_takeaways_heading');
        });
    }
};
