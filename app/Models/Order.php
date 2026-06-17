<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_type',
        'total_payment',
        'status',
        'receiver_name',
        'receiver_phone',
        'receiver_address',
        'receiver_subdistrict',
        'receiver_city',
        'shipping_method',
        'shipping_fee',
        'payment_method',
        'payment_proof_url',
        'delivery_proof_url',
        'gosend_fee_added',
        'gosend_fee_paid',
        'gosend_payment_proof_url',
        'is_po',
        'po_deficiency_kg',
        'po_est_available_date',
        'status_logs',
    ];

    protected $casts = [
        'total_payment' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'po_deficiency_kg' => 'decimal:2',
        'po_est_available_date' => 'datetime',
        'gosend_fee_added' => 'boolean',
        'gosend_fee_paid' => 'boolean',
        'is_po' => 'boolean',
        'status_logs' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shipping()
    {
        return $this->hasOne(Shipping::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function generateInvoiceNumber(): string
    {
        $today = now()->format('Ymd');
        $count = static::whereDate('created_at', now())->count() + 1;
        return 'INV/' . $today . '/' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    public function addStatusLog(string $status): void
    {
        $logs = $this->status_logs ?? [];
        $logs[] = [
            'status' => $status,
            'timestamp' => now()->toIso8601String(),
        ];
        $this->update(['status_logs' => $logs]);
    }
}
