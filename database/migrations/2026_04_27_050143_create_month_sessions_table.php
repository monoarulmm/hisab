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
        Schema::create('month_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('mess_id'); // মেসের ইনভাইট কোড বা আইডি
            $table->unsignedBigInteger('manager_id'); // এই সেশনের দায়িত্বপ্রাপ্ত ম্যানেজার

            $table->string('session_title'); // সেশনের নাম (যেমন: "রমজান মাস" বা "এপ্রিল সেশন")
            $table->date('start_date'); // যে তারিখে সেশন শুরু হলো
            $table->date('end_date')->nullable(); // যে তারিখে সেশন ক্লোজ হলো

            $table->boolean('is_active')->default(true); // সেশন চালু আছে কি না (Open/Closed)

            // ক্লোজিং স্ট্যাটাস সংরক্ষণের জন্য
            $table->decimal('final_meal_rate', 8, 2)->nullable();
            $table->decimal('total_cost', 12, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('month_sessions');
    }
};
