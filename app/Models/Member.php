<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'masjid_id',
        'member_id',
        'name',
        'ic_number',
        'email',
        'phone',
        'address',
        'postcode',
        'city',
        'state',
        'status',
        'registration_date',
        'notes'
    ];

    protected $casts = [
        'registration_date' => 'date',
    ];

    public function masjid()
    {
        return $this->belongsTo(Masjid::class);
    }

    public function dependents()
    {
        return $this->hasMany(Dependent::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function notificationLogs()
    {
        return $this->hasMany(NotificationLog::class);
    }
}
