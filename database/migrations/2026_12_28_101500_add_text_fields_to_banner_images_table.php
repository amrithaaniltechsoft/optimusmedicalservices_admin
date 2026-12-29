<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('banner_images', function (Blueprint $table) {
            $table->string('kicker')->nullable()->after('title');
            $table->string('heading')->nullable()->after('kicker');
            $table->text('description')->nullable()->after('heading');
        });

        DB::table('banner_images')
            ->whereNull('heading')
            ->update([
                'kicker' => 'Optimus Medical Services',
                'heading' => 'Your Trusted Partner in Claims Verification.',
                'description' => 'Investigating. Protecting. Delivering Truth. We specialize in health insurance medical claim investigations, bringing accuracy, integrity and transparency to every verification.',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banner_images', function (Blueprint $table) {
            $table->dropColumn(['kicker', 'heading', 'description']);
        });
    }
};
