<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total number of books', Book::count()),
            Stat::make('Number of favorite books', Book::where('is_favorite', true)->count()),
            Stat::make('Number of books published this year', Book::whereYear('published_at', now()->year)->count()),
        ];
    }
}
