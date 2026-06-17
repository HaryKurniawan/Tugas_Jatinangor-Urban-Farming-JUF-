<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QCRecord extends Model
{
    protected $fillable = [
        'date',
        'vegetable',
        'harvest_weight_kg',
        'resulting_packs',
        'officer_name',
        'notes',
        'checklist',
        'image_weighing',
        'image_packaging',
        'image_qc',
    ];

    protected $casts = [
        'date' => 'date',
        'harvest_weight_kg' => 'decimal:2',
        'resulting_packs' => 'integer',
        'checklist' => 'array',
    ];
}
