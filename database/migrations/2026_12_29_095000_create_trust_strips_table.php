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
        Schema::create('trust_strips', function (Blueprint $table) {
            $table->id();
            $table->string('heading');
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('card_1_title');
            $table->text('card_1_description');
            $table->string('card_2_title');
            $table->text('card_2_description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trust_strips');
    }
};
