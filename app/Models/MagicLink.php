<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class MagicLink extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'masjid_id',
        'created_by',
        'token',
        'email',
        'name',
        'phone',
        'used_at',
        'used_by_member_id',
        'expires_at',
    ];

    protected $casts = [
        'used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (MagicLink $model) {
            if (empty($model->token)) {
                $model->token = Str::random(64);
            }
        });
    }

    public function masjid()
    {
        return $this->belongsTo(Masjid::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function usedByMember()
    {
        return $this->belongsTo(Member::class, 'used_by_member_id');
    }

    public function isUsed(): bool
    {
        return $this->used_at !== null;
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isValid(): bool
    {
        return !$this->isUsed() && !$this->isExpired();
    }
}
