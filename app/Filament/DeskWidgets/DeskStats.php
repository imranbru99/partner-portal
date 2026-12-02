<?php

namespace App\Filament\DeskWidgets;

use App\Models\PartnerShare;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Partner portal', (string) PartnerShare::query()->count())
                ->description('Partnerroom records')
                ->color('primary'),
        ];
    }
}
