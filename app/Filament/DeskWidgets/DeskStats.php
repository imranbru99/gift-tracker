<?php

namespace App\Filament\DeskWidgets;

use App\Models\GiftIdea;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Gifts', (string) GiftIdea::query()->count())
                ->description('Giftlist records')
                ->color('primary'),
        ];
    }
}
