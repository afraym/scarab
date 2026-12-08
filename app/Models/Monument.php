<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Monument extends Model
{
    protected $fillable = [
        'slug', 'title', 'region', 'place', 'image', 'summary', 'see', 'tips', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'see' => 'array',
            'tips' => 'array',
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
