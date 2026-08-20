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
        Schema::create('restaurant', function (Blueprint $table) {
            $table->id();
            $table->string('rest_role_id');
            $table->string('name');
            // $table->string('email');
            $table->string('city');
            $table->string('b_address');
            $table->string('region');
            $table->string('contact');
            $table->string('url');
            $table->string('license_no');
            $table->integer('max_seating');
            // $table->string('offer')->nullable();
            $table->string('more_option_1')->nullable();
            $table->string('more_option_2')->nullable();
            $table->string('more_option_3')->nullable();
            $table->string('more_option_4')->nullable();
            $table->string('more_option_5')->nullable();
            $table->string('cuisine_option_1')->nullable();
            $table->string('cuisine_option_2')->nullable();
            $table->string('cuisine_option_3')->nullable();
            $table->string('cuisine_option_4')->nullable();
            $table->string('cuisine_option_5')->nullable();
            $table->string('cuisine_option_6')->nullable();
            $table->string('cuisine_option_7')->nullable();
            $table->string('cuisine_option_8')->nullable();
            $table->string('cuisine_option_9')->nullable();
            $table->string('cuisine_option_10')->nullable();
            $table->string('cuisine_option_11')->nullable();
            $table->string('cuisine_option_12')->nullable();
            $table->string('cuisine_option_13')->nullable();
            $table->string('cuisine_option_14')->nullable();
            // $table->string('paypal');
            $table->string('main_img')->nullable();
            $table->enum('status', ['0', '1'])->default('0');
            $table->enum('mapping', ['0', '1'])->default('0');
            $table->enum('sponsor', ['0', '1'])->default('0');
            $table->enum('approval', ['0', '1', '2'])->default('0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant');
    }
};
