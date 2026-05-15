<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'email', 
        'phone', 
        'amount', 
        'order_id', 
        'razorpay_payment_id', 
        'status',
        'plan_name',
        'plan_id',
        'billing_cycle',
        'billing_type'
    ];
}