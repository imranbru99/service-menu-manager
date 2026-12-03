<?php

namespace App\Filament\DeskWidgets;

use App\Models\ServiceMenuManagerRecord;
use App\Models\ServiceMenuManagerParty;
use App\Models\ServiceMenuManagerCash;
use App\Models\ServiceMenuManagerCrew;
use App\Models\ServiceMenuManagerSupply;
use App\Models\ServiceMenuManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Service Menu Manager', (string) ServiceMenuManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Service Menu Manager', (string) ServiceMenuManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live party rows')->color('primary'),            Stat::make('Money · Grovefield', (string) ServiceMenuManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Singapore', (string) ServiceMenuManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Service Menu Manager', (string) ServiceMenuManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Grovefield', (string) ServiceMenuManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live diary rows')->color('primary'),
        ];
    }
}
