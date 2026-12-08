<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CruiseType extends Model
{
    protected $fillable = [
        'slug', 'title', 'lead', 'image', 'boats', 'points', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'boats' => 'array',
            'points' => 'array',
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
