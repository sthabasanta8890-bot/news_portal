<?php

namespace App\Filament\Widgets;

use App\Models\Advertise;
use App\Models\Article;
use App\Models\Category;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Statswidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Categories', Category::count())
            ->url(route('filament.resources.categories.index')),
            Stat::make('Total Articles', Article::count()),
            Stat::make('Total Advertise', Advertise::count()),
        ];
    }
}
