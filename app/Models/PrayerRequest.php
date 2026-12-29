<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrayerRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'submitted_by_member_id',
        'title',
        'description',
        'request_type',
        'confidentiality',
        'publication_consent',
        'status',
        'assigned_to',
        'submitted_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'publication_consent' => 'boolean',
            'submitted_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'submitted_by_member_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(PrayerAssignment::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(PrayerUpdate::class)->latest();
    }
}
