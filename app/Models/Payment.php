<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'payment_id',
        'member_id',
        'fee_id',
        'amount',
        'payment_method',
        'payment_date',
        'reference_number',
        'status',
        'receipt_path',
        'gateway_response',
        'notes',
        'verified_by',
        'verified_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'verified_at' => 'datetime',
        'gateway_response' => 'array',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function fee()
    {
        return $this->belongsTo(Fee::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
