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
        // ডবল Schema::create কেটে দিয়ে ঠিক করা হয়েছে
        Schema::create('meals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('month_session_id');
            $table->date('date'); // কোন দিনের মিল

            // ডাটা টাইপ float রাখা হয়েছে আপনার চাহিদা অনুযায়ী
            $table->float('breakfast')->default(0);
            $table->float('lunch')->default(0);
            $table->float('dinner')->default(0);
            $table->float('count')->default(0);

            $table->timestamps();

            // ফরেন কি রিলেশন
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};
