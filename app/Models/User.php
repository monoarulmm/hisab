<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',    // এটি যোগ করুন
        'address',  // এটি যোগ করুন
        'mess_id', // এটি যোগ করুন
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // public function mess()
    // {
    //     return $this->belongsTo(mess::class);
    // }


    public function mess()
    {
        // এখানে 'mess_id' হলো users টেবিলের কলাম
        // আর 'invite_code' হলো messes টেবিলের কলাম
        return $this->belongsTo(mess::class, 'mess_id', 'invite_code');
    }
    // app/Models/User.php

    public function meals()
    {
        return $this->hasMany(Meal::class);
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }


    // User.php
    public function stores()
    {
        return $this->belongsToMany(Store::class)->withPivot('role', 'status');
    }
}
