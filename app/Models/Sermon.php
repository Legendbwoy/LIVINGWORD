<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sermon extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'speaker',
        'sermon_date',
        'scripture',
        'category_id',
        'audio_path',
        'video_url',
        'thumbnail_path',
        'duration',
        'visibility',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'sermon_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(SermonCategory::class, 'category_id');
    }

    public function scopePublishedPublic($query)
    {
        return $query->where('status', 'published')->where('visibility', 'public');
    }
}
