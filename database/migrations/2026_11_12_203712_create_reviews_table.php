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
        $table->string('name'); // গ্রাহকের নাম
        $table->unsignedTinyInteger('rating')->default(5); // রেটিং (১ থেকে ৫)
        $table->text('comment'); // রিভিউ বা মন্তব্য
        $table->string('image')->nullable(); // গ্রাহকের ছবি (ঐচ্ছিক)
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
