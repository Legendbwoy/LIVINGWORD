<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Meeting extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'category',
        'department_id',
        'host_user_id',
        'meeting_provider',
        'provider_room_id',
        'starts_at',
        'ends_at',
        'access_type',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_user_id');
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(MeetingInvitation::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(MeetingAttendance::class);
    }

    public function isJoinableBy(User $user): bool
    {
        if ($user->hasAnyRole(['Super Administrator', 'Ministry Administrator']) || $this->host_user_id === $user->id) {
            return true;
        }

        if ($this->status === 'cancelled' || $this->status === 'ended') {
            return false;
        }

        $member = $user->member;
        if (!$member) {
            return false;
        }

        return match ($this->access_type) {
            'all_members' => true,
            'department' => $this->department_id
                ? $member->departments()->where('departments.id', $this->department_id)->exists()
                : false,
            'invited_only' => $this->invitations()->where('member_id', $member->id)->exists(),
            default => false,
        };
    }
}
