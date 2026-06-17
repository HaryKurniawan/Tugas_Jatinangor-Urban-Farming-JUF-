<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'type',
        'avg_weight_grams',
        'min_weight_grams',
        'max_weight_grams',
        'price_per_pack',
        'price_per_kg',
        'stock',
        'is_active',
    ];

    protected $casts = [
        'avg_weight_grams' => 'decimal:2',
        'min_weight_grams' => 'decimal:2',
        'max_weight_grams' => 'decimal:2',
        'price_per_pack' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class);
    }
}
