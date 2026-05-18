<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class mess extends Model
{
    protected $fillable = ['name', 'invite_code', 'creator_id'];
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function activeMonth()
    {
        return $this->hasOne(MonthSession::class)->where('is_active', true);
    }


    public function activeSession()
    {
        return $this->hasOne(MonthSession::class)->where('is_active', true);
    }
}
