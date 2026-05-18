<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            // কে বাজার বা খরচটি করেছে
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('month_session_id')->constrained()->onDelete('cascade');

            $table->string('category')->default('Bazar'); // Bazar, Rent, etc.
            $table->decimal('amount', 10, 2);
            $table->date('date');
            $table->string('description')->nullable();

            // বাজারের খরচ (যা মিল রেটে প্রভাব ফেলবে) নাকি ফিক্সড খরচ (রেন্ট/ওয়াইফাই)
            $table->enum('type', ['meal_related', 'fixed_cost'])->default('meal_related');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
