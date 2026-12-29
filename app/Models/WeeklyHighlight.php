<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WeeklyHighlight extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'monthly_theme_id',
        'title',
        'week_number',
        'scripture',
        'body',
        'key_lessons',
        'reflection_questions',
        'prayer_points',
        'declarations',
        'featured_image',
        'media_url',
        'study_material_path',
        'author_id',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'key_lessons' => 'array',
            'reflection_questions' => 'array',
            'prayer_points' => 'array',
            'declarations' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function monthlyTheme(): BelongsTo
    {
        return $this->belongsTo(MonthlyTheme::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
