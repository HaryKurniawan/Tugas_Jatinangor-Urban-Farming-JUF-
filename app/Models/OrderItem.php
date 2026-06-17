<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'vegetable_type',
        'qty',
        'unit',
        'price',
        'converted_packs',
    ];

    protected $casts = [
        'qty' => 'integer',
        'price' => 'decimal:2',
        'converted_packs' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getSubtotalAttribute(): float
    {
        return $this->qty * $this->price;
    }
}
