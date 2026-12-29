<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SermonCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function sermons(): HasMany
    {
        return $this->hasMany(Sermon::class, 'category_id');
    }
}
