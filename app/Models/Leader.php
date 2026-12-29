<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Leader extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'member_id',
        'department_id',
        'title',
        'biography',
        'public_contact',
        'public_visibility',
        'display_order',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'public_visibility' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function scopePubliclyVisible($query)
    {
        return $query->where('public_visibility', true)
            ->where('status', 'active')
            ->orderBy('display_order');
    }
}
