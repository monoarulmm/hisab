<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'mess_id',
        'title',
        'content',
        'is_active', // যদি আপনার টেবিলে এই ফিল্ডটি থাকে
    ];

    /**
     * Relation with Mess (Optional but Recommended)
     */
    public function mess()
    {
        return $this->belongsTo(Mess::class);
    }
}
