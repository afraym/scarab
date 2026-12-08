<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'ref', 'type', 'status', 'name', 'email', 'phone', 'country', 'style', 'boat',
        'days', 'adults', 'children', 'party', 'start_date', 'end_date', 'flexible',
        'destinations', 'activities', 'tour_slug', 'tour_title', 'estimate', 'notes', 'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'destinations' => 'array',
            'activities' => 'array',
            'party' => 'array',
            'flexible' => 'boolean',
            'estimate' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function partySummary(): string
    {
        $parts = [];
        foreach ($this->party['lines'] ?? [] as $line) {
            $parts[] = $line['label'] ?? '';
        }

        return implode(' · ', array_filter($parts));
    }
}
