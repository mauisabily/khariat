<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    protected $fillable = [
        'masjid_id',
        'name',
        'type',
        'amount',
        'description',
        'is_active',
        'valid_from',
        'valid_until'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'amount' => 'decimal:2',
        'valid_from' => 'date',
        'valid_until' => 'date',
    ];

    public function masjid()
    {
        return $this->belongsTo(Masjid::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }
}
