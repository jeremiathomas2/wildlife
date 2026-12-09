<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'copy', 'image', 'video', 'alt',
        'duration', 'priority', 'sort_order', 'status',
    ];

    protected $casts = [
        'priority' => 'boolean',
        'duration' => 'integer',
        'sort_order' => 'integer',
    ];

    public const STATUSES = ['published', 'draft'];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
