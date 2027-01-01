<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('client_logos', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('image');
            $table->timestamps();
        });

        if (Schema::hasColumn('customer_reviews', 'logo')) {
            Schema::table('customer_reviews', function (Blueprint $table) {
                $table->dropColumn('logo');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_logos');

        if (! Schema::hasColumn('customer_reviews', 'logo')) {
            Schema::table('customer_reviews', function (Blueprint $table) {
                $table->string('logo')->nullable()->after('company');
            });
        }
    }
};
