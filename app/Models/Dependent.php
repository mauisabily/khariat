<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dependent extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'member_id',
        'name',
        'ic_number',
        'relationship',
        'phone',
        'status',
        'approval_status',
        'date_of_birth',
        'notes'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
