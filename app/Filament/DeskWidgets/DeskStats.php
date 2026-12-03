<?php

namespace App\Filament\DeskWidgets;

use App\Models\GarageComplianceRecord;
use App\Models\GarageComplianceParty;
use App\Models\GarageComplianceCash;
use App\Models\GarageComplianceCrew;
use App\Models\GarageComplianceSupply;
use App\Models\GarageComplianceDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Garage Compliance', (string) GarageComplianceRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Garage Compliance', (string) GarageComplianceParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live party rows')->color('primary'),            Stat::make('Money · Ridgeloft', (string) GarageComplianceCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mexico City', (string) GarageComplianceCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Garage Compliance', (string) GarageComplianceSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ridgeloft', (string) GarageComplianceDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live diary rows')->color('primary'),
        ];
    }
}
