<?php

namespace App\Filament\DeskWidgets;

use App\Models\PurchaseOrderEducationRecord;
use App\Models\PurchaseOrderEducationParty;
use App\Models\PurchaseOrderEducationCash;
use App\Models\PurchaseOrderEducationCrew;
use App\Models\PurchaseOrderEducationSupply;
use App\Models\PurchaseOrderEducationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Purchase Order Education', (string) PurchaseOrderEducationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Purchase Order Education', (string) PurchaseOrderEducationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live party rows')->color('primary'),            Stat::make('Money · Boldroom', (string) PurchaseOrderEducationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Manila', (string) PurchaseOrderEducationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Purchase Order Education', (string) PurchaseOrderEducationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Boldroom', (string) PurchaseOrderEducationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live diary rows')->color('primary'),
        ];
    }
}
