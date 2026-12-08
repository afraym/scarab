<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $fillable = [
        'slug', 'title', 'days_label', 'days', 'price', 'child_prices', 'image', 'gallery', 'category', 'boat', 'stay_kind', 'stay_label',
        'places', 'is_featured', 'is_published', 'home_order', 'summary',
        'highlights', 'included', 'excluded', 'itinerary', 'preset',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'child_prices' => 'array',
            'gallery' => 'array',
            'places' => 'array',
            'highlights' => 'array',
            'included' => 'array',
            'excluded' => 'array',
            'itinerary' => 'array',
            'preset' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /** Cover + gallery images, unique, for the tour page. */
    public function galleryImages(): array
    {
        $paths = [];
        if ($this->image) {
            $paths[] = $this->image;
        }
        foreach ($this->gallery ?? [] as $item) {
            if (is_string($item) && $item !== '') {
                $paths[] = $item;
            } elseif (is_array($item) && ! empty($item['path'])) {
                $paths[] = $item['path'];
            }
        }

        return array_values(array_unique($paths));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->published()->where('is_featured', true)->orderBy('home_order');
    }

    /** Normalized child price brackets for forms and estimates. */
    public function childBrackets(): array
    {
        $brackets = [];
        foreach ($this->child_prices ?? [] as $index => $row) {
            $from = (int) ($row['age_from'] ?? 0);
            $to = (int) ($row['age_to'] ?? 0);
            if ($to < $from) {
                [$from, $to] = [$to, $from];
            }
            $label = trim((string) ($row['label'] ?? ''));
            if ($label === '') {
                $label = $from === $to
                    ? "Child age {$from}"
                    : "Child {$from}–{$to} years";
            }
            $brackets[] = [
                'key' => 'bracket_'.$index,
                'label' => $label,
                'age_from' => $from,
                'age_to' => $to,
                'price' => (float) ($row['price'] ?? 0),
            ];
        }

        return $brackets;
    }

    /**
     * @param  array<string,int>  $childCounts  keyed by bracket_0, bracket_1, ...
     * @return array{adults:int,children:int,lines:array,total:float}
     */
    public function quote(int $adults, array $childCounts = []): array
    {
        $adults = max(1, min(20, $adults));
        $adultPrice = (float) $this->price;
        $lines = [[
            'label' => $adults.' × Adult',
            'qty' => $adults,
            'unit' => $adultPrice,
            'total' => $adultPrice * $adults,
        ]];

        $childrenTotal = 0;
        foreach ($this->childBrackets() as $bracket) {
            $qty = max(0, min(20, (int) ($childCounts[$bracket['key']] ?? 0)));
            if ($qty < 1) {
                continue;
            }
            $lineTotal = $bracket['price'] * $qty;
            $childrenTotal += $qty;
            $lines[] = [
                'label' => $qty.' × '.$bracket['label'],
                'qty' => $qty,
                'unit' => $bracket['price'],
                'total' => $lineTotal,
                'age_from' => $bracket['age_from'],
                'age_to' => $bracket['age_to'],
            ];
        }

        $total = 0.0;
        foreach ($lines as $line) {
            $total += $line['total'];
        }

        return [
            'adults' => $adults,
            'children' => $childrenTotal,
            'lines' => $lines,
            'total' => round($total, 2),
        ];
    }
}
