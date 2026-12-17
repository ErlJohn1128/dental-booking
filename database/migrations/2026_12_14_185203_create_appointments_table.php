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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();

            $table->string('name');
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();

            $table->boolean('contact_consent')->default(false);
            
            $table->string('purpose');
            $table->text('concern');

            $table->dateTime('start_time');
            $table->dateTime('end_time');

            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
