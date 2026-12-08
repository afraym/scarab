<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Tour;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Published tours', Tour::query()->where('is_published', true)->count())
                ->description('Live on the website')
                ->icon('heroicon-o-map'),
            Stat::make('New inquiries', Inquiry::query()->where('status', 'new')->count())
                ->description('Waiting for a reply')
                ->color('warning')
                ->icon('heroicon-o-inbox'),
            Stat::make('Blog posts', Post::query()->where('is_published', true)->count())
                ->description('Published articles')
                ->icon('heroicon-o-newspaper'),
            Stat::make('Bookings this month', Inquiry::query()
                ->where('type', 'booking')
                ->where('created_at', '>=', now()->startOfMonth())
                ->count())
                ->description(now()->format('F Y'))
                ->icon('heroicon-o-calendar-days'),
        ];
    }
}
