<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    protected $fillable = [
        'slug', 'title', 'kind', 'days_label', 'image', 'summary', 'tour_slug', 'days_plan', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'days_plan' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }
}
