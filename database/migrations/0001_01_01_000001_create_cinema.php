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
        Schema::create('cinemas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('size'); // Total number of seats per cinema
            $table->integer('capacity'); // Remaining sits after (size - no. of reservations)
            $table->enum('status', ['active', 'inactive']);
            $table->timestamps();
        });

        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cinema_id');
            $table->char('row_letter', 1);
            $table->tinyInteger('column_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cinemas');
        Schema::dropIfExists('seats');
    }
};
