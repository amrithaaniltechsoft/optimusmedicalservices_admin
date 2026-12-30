<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('overview_heading')->nullable()->after('short_description');
            $table->string('highlights_heading')->nullable()->after('image');
            $table->string('process_heading')->nullable()->after('highlights');
        });

        DB::table('services')->orderBy('id')->get()->each(function (object $service): void {
            DB::table('services')
                ->where('id', $service->id)
                ->update([
                    'overview_heading' => $service->overview_heading ?: 'How we verify ' . $service->title,
                    'highlights_heading' => $service->highlights_heading ?: 'What we audit & validate',
                    'process_heading' => $service->process_heading ?: 'Step-by-step investigation process',
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'overview_heading',
                'highlights_heading',
                'process_heading',
            ]);
        });
    }
};
