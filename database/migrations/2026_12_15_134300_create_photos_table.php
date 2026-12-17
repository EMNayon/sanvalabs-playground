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
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image')->nullable();

            // The uploaded file, kept only to compare with the processed one.
            $table->unsignedInteger('original_size')->nullable();
            $table->string('original_type')->nullable();
            $table->unsignedSmallInteger('original_width')->nullable();
            $table->unsignedSmallInteger('original_height')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
