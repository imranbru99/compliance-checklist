<?php

namespace App\Filament\DeskWidgets;

use App\Models\ComplianceItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Compliance', (string) ComplianceItem::query()->count())
                ->description('Comply records')
                ->color('primary'),
        ];
    }
}
