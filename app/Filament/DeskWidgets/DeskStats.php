<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeekSlot;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Week', (string) WeekSlot::query()->count())
                ->description('Weekgrid records')
                ->color('primary'),
        ];
    }
}
