<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    protected $fillable = [
        'date',
        'vegetable',
        'type',
        'qty',
        'description',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'integer',
    ];
}
