<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;

    /**
     * Mass Assignment এর জন্য অনুমোদিত কলামগুলো।
     */
    protected $fillable = [
        'user_id',
        'month_session_id',
        'category',
        'amount',
        'date',
        'description',
        'type', // meal_related অথবা fixed_cost
    ];

    /**
     * রিলেশনশিপ: এই খরচটি কোন মেম্বার করেছে তার তথ্য পেতে।
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * রিলেশনশিপ: এই খরচটি কোন সেশনের অধীনে।
     */
    public function session()
    {
        return $this->belongsTo(MonthSession::class, 'month_session_id');
    }

    public function monthSession()
    {
        return $this->belongsTo(MonthSession::class, 'month_session_id');
    }
}
