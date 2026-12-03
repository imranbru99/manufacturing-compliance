<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManufacturingComplianceRecord;
use App\Models\ManufacturingComplianceParty;
use App\Models\ManufacturingComplianceCash;
use App\Models\ManufacturingComplianceCrew;
use App\Models\ManufacturingComplianceSupply;
use App\Models\ManufacturingComplianceDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manufacturing Compliance', (string) ManufacturingComplianceRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manufacturing Compliance', (string) ManufacturingComplianceParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live party rows')->color('primary'),            Stat::make('Money · Crownhouse', (string) ManufacturingComplianceCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Jakarta', (string) ManufacturingComplianceCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manufacturing Compliance', (string) ManufacturingComplianceSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Crownhouse', (string) ManufacturingComplianceDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live diary rows')->color('primary'),
        ];
    }
}
