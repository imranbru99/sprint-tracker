<?php

namespace App\Filament\DeskWidgets;

use App\Models\Sprint;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Sprints', (string) Sprint::query()->count())
                ->description('Sprintdesk records')
                ->color('primary'),
        ];
    }
}
