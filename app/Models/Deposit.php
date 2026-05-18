<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Deposit extends Model
{
    use HasFactory;

    /**
     * যে কলামগুলোতে মাস অ্যাসাইনমেন্ট (Mass Assignment) করা যাবে।
     */
    protected $fillable = [
        'user_id',            // ইউজার আইডি
        'month_session_id',   // সেশন আইডি
        'amount',             // জমার পরিমাণ
        'date',               // জমার তারিখ
    ];

    /**
     * রিলেশনশিপ: এই জমাটি কোন ইউজারের
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * রিলেশনশিপ: এই জমাটি কোন সেশনের আন্ডারে
     */
    public function session()
    {
        return $this->belongsTo(MonthSession::class, 'month_session_id');
    }
}
