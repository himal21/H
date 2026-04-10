<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Product Model
 * Represents Hot Wheels products with details like price, stock, category.
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'product_name', 'brand', 'model_code',
        'description', 'price', 'stock', 'image', 'is_featured', 'status'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
    ];

    // Product belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Product has many cart items
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    // Product has many order items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Active products scope
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Featured products scope
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Low stock scope (stock <= 5)
    public function scopeLowStock($query)
    {
        return $query->where('stock', '<=', 5)->where('status', 'active');
    }
}
