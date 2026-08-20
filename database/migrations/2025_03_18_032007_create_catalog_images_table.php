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
        Schema::create('catalog_images', function (Blueprint $table) {
            $table->id();
            $table->string('role_id');
            $table->string('rest_id');
            $table->string('catalog_img');
            // $table->string('catalog_img_2');
            // $table->string('catalog_img_3');
            // $table->string('catalog_img_4');
            // $table->string('catalog_img_5');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_images');
    }
};
