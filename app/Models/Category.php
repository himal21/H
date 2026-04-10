<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Category Model
 * Represents product categories like Toy Cars, Track Sets, Premium Collections, Combo Packs.
 */
class Category extends Model
{
    use HasFactory;

    protected $fillable = ['category_name', 'description', 'status'];

    // Category has many products
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Active categories only
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
