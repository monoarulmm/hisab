<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    //

    protected $fillable = [
        'name',
        'phone',
        'address',
        'logo',
        'owner_id'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }


    // Store.php
    public function members()
    {
        return $this->belongsToMany(User::class)->withPivot('role', 'status');
    }

    public function pendingUsers()
    {
        return $this->belongsToMany(User::class, 'store_user')
            ->withPivot('role', 'status')
            ->wherePivot('status', 'pending');
    }
}
