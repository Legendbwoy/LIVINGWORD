<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramMedia extends Model
{
    protected $table = 'program_media';

    protected $fillable = [
        'program_id',
        'file_path',
        'media_type',
        'caption',
        'is_featured',
        'visibility',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
