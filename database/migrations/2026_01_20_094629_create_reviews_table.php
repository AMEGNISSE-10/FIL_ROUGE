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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Client who gives the review
            $table->foreignId('reviewee_id')->constrained('users')->onDelete('cascade'); // Prestataire being reviewed
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null'); // Related service
            $table->integer('rating')->unsigned()->between(1, 5); // Rating from 1 to 5
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};