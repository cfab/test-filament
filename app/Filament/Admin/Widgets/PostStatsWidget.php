<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PostStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total des Posts', Post::count())
                ->description('Nombre total d\'articles')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make('Posts Publiés', Post::where('is_published', true)->count())
                ->description('Articles en ligne')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make('Brouillons', Post::where('is_published', false)->count())
                ->description('Articles en cours')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('warning'),

            Stat::make('Cette Semaine', Post::where('created_at', '>=', now()->startOfWeek())->count())
                ->description('Nouveaux articles')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),
        ];
    }
}
