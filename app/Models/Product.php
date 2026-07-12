<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'category',
        'stock',
        'minimum_stock',
        'price',
        'image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Get all stock transactions for this product.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Check if the product is low on stock.
     */
    public function isLowStock()
    {
        return $this->stock <= $this->minimum_stock;
    }

    /**
     * Increase stock.
     */
    public function stockIn($quantity)
    {
        $this->increment('stock', $quantity);
    }

    /**
     * Decrease stock.
     */
    public function stockOut($quantity)
    {
        if ($quantity > $this->stock) {
            return false;
        }

        $this->decrement('stock', $quantity);

        return true;
    }
}