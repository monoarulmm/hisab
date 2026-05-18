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
        Schema::create('messes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // মেসের নাম
            $table->string('invite_code')->unique(); // ৬ অক্ষরের ইউনিক কোড যা দিয়ে সবাই জয়েন করবে
            $table->unsignedBigInteger('creator_id'); // কে মেসটি প্রথম তৈরি করেছিল
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messes');
    }
};
