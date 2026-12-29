<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'event_type',
        'venue',
        'banner_path',
        'starts_at',
        'ends_at',
        'registration_required',
        'registration_capacity',
        'registration_deadline',
        'responsible_department_id',
        'contact_person',
        'is_featured',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'published_at' => 'datetime',
            'registration_required' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'responsible_department_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(ProgramRegistration::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(ProgramMedia::class);
    }

    public function attendanceSessions(): HasMany
    {
        return $this->hasMany(AttendanceSession::class);
    }

    public function scopeUpcoming($query)
    {
        return $query->whereIn('status', ['published', 'registration_open'])
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at');
    }

    public function hasAvailableCapacity(): bool
    {
        if (is_null($this->registration_capacity)) {
            return true;
        }

        return $this->registrations()->where('registration_status', 'registered')->count() < $this->registration_capacity;
    }
}
