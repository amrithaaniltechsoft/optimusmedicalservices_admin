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
        Schema::create('contact_banners', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow');
            $table->string('heading');
            $table->text('description');
            $table->string('button_label')->default("Let's connect");
            $table->string('button_href')->default('tel:07559904333');
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_banners');
    }
};
