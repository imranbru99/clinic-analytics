<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicAnalyticsRecord;
use App\Models\ClinicAnalyticsParty;
use App\Models\ClinicAnalyticsCash;
use App\Models\ClinicAnalyticsCrew;
use App\Models\ClinicAnalyticsSupply;
use App\Models\ClinicAnalyticsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Analytics', (string) ClinicAnalyticsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Analytics', (string) ClinicAnalyticsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Vividyard', (string) ClinicAnalyticsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) ClinicAnalyticsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Analytics', (string) ClinicAnalyticsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Vividyard', (string) ClinicAnalyticsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
