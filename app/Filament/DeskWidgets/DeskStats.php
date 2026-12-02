<?php

namespace App\Filament\DeskWidgets;

use App\Models\DebtRow;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Debts', (string) DebtRow::query()->count())
                ->description('Debtline records')
                ->color('primary'),
        ];
    }
}
