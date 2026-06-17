<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraDistribution extends Model
{
    protected $fillable = [
        'date',
        'mitra_id',
        'mitra_name',
        'status',
        'payment_method',
        'payment_proof_url',
        'invoice_number',
        'total_payment',
        'payment_date',
    ];

    protected $casts = [
        'date' => 'date',
        'total_payment' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    public function mitra()
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    public function items()
    {
        return $this->hasMany(MitraDistributionItem::class);
    }
}
