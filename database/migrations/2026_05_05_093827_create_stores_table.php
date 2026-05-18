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
        // Migration for Stores Table
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->text('address');
            $table->string('logo')->nullable();
            $table->unsignedBigInteger('owner_id'); // কে এই দোকানটি তৈরি করেছে
            $table->timestamps();
        });

        // Migration for Store-User (Access Control)
        Schema::create('store_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->enum('role', ['manager', 'staff', 'viewer'])->default('staff');
            $table->enum('status', ['pending', 'active'])->default('pending'); // এক্সেস রিকোয়েস্ট স্ট্যাটাস
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
