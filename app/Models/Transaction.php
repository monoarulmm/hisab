<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{

    protected $fillable = [
        'store_id',
        'customer_id',
        'total_amount',
        'paid_amount',
        'due_amount',
        'invoice_no',
        'payment_method',
        'product_details'
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    protected $casts = [
        'product_details' => 'array',
    ];
}
