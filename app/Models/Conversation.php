<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'type',
        'title',
        'department_id',
        'created_by',
        'status',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'conversation_members')
            ->withPivot(['role', 'joined_at', 'muted_at', 'left_at'])
            ->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function isAccessibleBy(User $user): bool
    {
        if ($this->type === 'general') {
            return (bool) $user->member || $user->isStaffOrAdmin();
        }

        $member = $user->member;
        if (!$member) {
            return $user->hasAnyRole(['Super Administrator', 'Group Moderator']);
        }

        if ($this->type === 'department' && $this->department_id) {
            return $member->departments()->where('departments.id', $this->department_id)->exists()
                || $this->members()->where('members.id', $member->id)->exists();
        }

        return $this->members()->where('members.id', $member->id)->exists();
    }
}
