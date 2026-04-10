<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Order Model
 * Represents a customer order with status tracking.
 */
class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'order_date', 'total_amount', 'order_status',
        'payment_method', 'shipping_address', 'remarks'
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    // Order belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Order has many order items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Order has one payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Scope: pending orders
    public function scopePending($query)
    {
        return $query->where('order_status', 'pending');
    }

    // Scope: delivered orders
    public function scopeDelivered($query)
    {
        return $query->where('order_status', 'delivered');
    }
}
