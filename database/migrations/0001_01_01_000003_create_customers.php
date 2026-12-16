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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique()->nullable(); // Required on the website, nullable on the walk-in interface
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id');

            // References the screening/sit pair to which the reservation is made
            $table->foreignId('screening_id');
            $table->foreignId('seat_id');
            $table->foreign(['screening_id', 'seat_id'])
                ->references(['screening_id', 'seat_id'])
                ->on('screening_seat');
        });
        
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id');
            $table->decimal('amount');
            $table->enum('mode', ['online', 'in-person']);
            $table->timestamp('paid_at');

            // Employee who entered the reservation via the walk-in interface
            $table->unsignedInteger('encoded_by')->nullable();
            $table->foreign('encoded_by')->references('number')->on('employees');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('customer_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('sessions');
    }
};
