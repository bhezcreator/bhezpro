<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Realization extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'client',
        'category',
        'description',
        'content',
        'technologies',
        'project_url',
        'completed_at',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'technologies' => 'array',
            'completed_at' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(RealizationImage::class)->orderBy('sort_order')->orderBy('id');
    }
}