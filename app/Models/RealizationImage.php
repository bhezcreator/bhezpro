<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RealizationImage extends Model
{
    protected $fillable = [
        'realization_id',
        'image',
        'alt_text',
        'sort_order',
    ];

    public function realization(): BelongsTo
    {
        return $this->belongsTo(Realization::class);
    }
}