<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'razorpay_order_id',
        'razorpay_payment_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'product_details',
        'amount_paid',
        'status',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
    ];
}
