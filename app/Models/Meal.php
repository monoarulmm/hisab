<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Meal extends Model
{
    use HasFactory;

    /**
     * Mass Assignment এর জন্য অনুমতি দেওয়া কলামগুলো।
     */
    protected $fillable = [
        'user_id',
        'month_session_id',
        'date',
        'breakfast',
        'lunch',
        'dinner',
        'count',
    ];

    /**
     * Boot Method: ডাটা সেভ বা আপডেট হওয়ার আগে 
     * অটোমেটিক ব্রেকফাস্ট, লাঞ্চ ও ডিনার যোগ করে count বের করবে।
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($meal) {
            $meal->count = $meal->breakfast + $meal->lunch + $meal->dinner;
        });
    }

    /**
     * রিলেশনশিপ: এই মিলটি কোন ইউজারের
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * রিলেশনশিপ: এই মিলটি কোন সেশনের আন্ডারে
     */
    public function session()
    {
        return $this->belongsTo(MonthSession::class, 'month_session_id');
    }
}
