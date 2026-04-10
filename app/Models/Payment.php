<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Payment Model
 * Stores payment transactions linked to orders.
 */
class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'payment_date', 'amount', 'payment_status', 'transaction_id'
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    // Payment belongs to an order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
