<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraDistributionItem extends Model
{
    protected $fillable = [
        'mitra_distribution_id',
        'vegetable',
        'distributed_qty',
        'sold_qty',
        'unsold_qty',
        'return_qty',
        'is_paid',
    ];

    protected $casts = [
        'distributed_qty' => 'integer',
        'sold_qty' => 'integer',
        'unsold_qty' => 'integer',
        'return_qty' => 'integer',
        'is_paid' => 'boolean',
    ];

    public function distribution()
    {
        return $this->belongsTo(MitraDistribution::class);
    }
}
