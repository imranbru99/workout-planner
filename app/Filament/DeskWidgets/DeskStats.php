<?php

namespace App\Filament\DeskWidgets;

use App\Models\WorkoutPlan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Plan', (string) WorkoutPlan::query()->count())
                ->description('Sessionplan records')
                ->color('primary'),
        ];
    }
}
