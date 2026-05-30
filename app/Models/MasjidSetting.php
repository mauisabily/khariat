<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasjidSetting extends Model
{
    protected $fillable = [
        'masjid_id',
        'collection_amount',
        'collection_frequency',
        'dep_spouse',
        'dep_child',
        'dep_child_max_age',
        'dep_child_unmarried_only',
        'dep_parent',
        'dep_sibling',
    ];

    protected $casts = [
        'collection_amount' => 'decimal:2',
        'dep_spouse' => 'boolean',
        'dep_child' => 'boolean',
        'dep_child_max_age' => 'integer',
        'dep_child_unmarried_only' => 'boolean',
        'dep_parent' => 'boolean',
        'dep_sibling' => 'boolean',
    ];

    public function masjid()
    {
        return $this->belongsTo(Masjid::class);
    }
}
