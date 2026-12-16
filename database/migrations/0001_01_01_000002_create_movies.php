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
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->json('actors');
            $table->json('genres');
            $table->decimal('score');
            $table->enum('rating', ['PG-13', 'R-18', 'G']);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['upcoming', 'showing', 'ended']);
            $table->string('trailer_url'); // To be embedded via i-frame

            // Employee who uploaded the movie details
            $table->unsignedInteger('encoded_by');
            $table->foreign('encoded_by')->references('number')->on('employees');

            $table->timestamps();
        });

        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id');
            $table->foreignId('cinema_id');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
        });

        Schema::create('screening_seat', function (Blueprint $table) {
            $table->foreignId('screening_id');
            $table->foreignId('seat_id');

            // Creates a composite key to avoid duplicate screening/seat pairs
            $table->primary(['screening_id', 'seat_id']);
        });

        Schema::create('prices', function (Blueprint $table) {
            $table->id();

            // References the screening/seat pair which this price belongs to
            $table->foreignId('screening_id');
            $table->foreignId('seat_id');
            $table->foreign(['screening_id', 'seat_id'])
                ->references(['screening_id', 'seat_id'])
                ->on('screening_seat');
            
            $table->decimal('current_price');
            $table->decimal('past_price')->nullable();
            
            // Employee who assigned the price
            $table->unsignedInteger('encoded_by');
            $table->foreign('encoded_by')->references('number')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
        Schema::dropIfExists('screenings');
        Schema::dropIfExists('screening_seat');
        Schema::dropIfExists('prices');
    }
};
