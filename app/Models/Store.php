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
}
