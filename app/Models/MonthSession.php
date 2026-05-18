<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthSession extends Model
{
    use HasFactory;

    // ১. ফিলএবল প্রপার্টিতে সব কলাম যোগ করুন (বানান ঠিক করা হয়েছে)
    protected $fillable = [
        'mess_id',
        'manager_id',
        'session_title', // মাইগ্রেশন অনুযায়ী নাম
        'start_date',
        'end_date',
        'is_active',
        'final_meal_rate',
        'total_cost'
    ];

    // ২. কাস্টিং ঠিক করুন
    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        // mess_id যদি migrations এ string হয় তবে string থাকবে, নয়তো integer
        'mess_id' => 'string',
    ];

    // ৩. রিলেশনশিপসমূহ

    // এই সেশনের ম্যানেজার কে?
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // এই সেশনটি কোন মেসের অধীনে?
    public function mess()
    {
        return $this->belongsTo(Mess::class, 'mess_id');
    }
}
