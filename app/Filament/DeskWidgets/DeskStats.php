<?php

namespace App\Filament\DeskWidgets;

use App\Models\SalonControlPanelRecord;
use App\Models\SalonControlPanelParty;
use App\Models\SalonControlPanelCash;
use App\Models\SalonControlPanelCrew;
use App\Models\SalonControlPanelSupply;
use App\Models\SalonControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Salon Control Panel', (string) SalonControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Salon Control Panel', (string) SalonControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldloft', (string) SalonControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lisbon', (string) SalonControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Salon Control Panel', (string) SalonControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldloft', (string) SalonControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
