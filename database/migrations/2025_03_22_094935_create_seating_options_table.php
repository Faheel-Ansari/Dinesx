<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seating_options', function (Blueprint $table) {
            $table->id();
            $table->string('role_id');
            $table->string('rest_id');
            $table->string('rest_name');
            // $table->string('table_name');
            $table->string('seating_option')->default('standard');
            $table->string('price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seating_options');
    }
};
