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
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->string('pay_date');
            $table->string('user_id');
            $table->string('rest_id');
            $table->string('rest_contact');
            $table->string('restaurant');
            $table->string('rest_location');
            $table->string('date');
            $table->string('name');
            $table->string('persons');
            $table->string('time');
            $table->string('table_id');
            $table->string('table_name');
            // $table->string('price');
            // $table->string('table_desc');
            // $table->string('no_chair');
            // $table->string('seating_option');
            $table->string('occasion')->nullable();
            $table->string('special_request')->nullable();
            $table->string('phone_no');
            $table->string('email');
            $table->enum('paid', ['0', '1'])->default('0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
