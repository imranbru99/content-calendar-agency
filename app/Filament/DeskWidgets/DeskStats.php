<?php

namespace App\Filament\DeskWidgets;

use App\Models\ContentCalendarAgencyRecord;
use App\Models\ContentCalendarAgencyParty;
use App\Models\ContentCalendarAgencyCash;
use App\Models\ContentCalendarAgencyCrew;
use App\Models\ContentCalendarAgencySupply;
use App\Models\ContentCalendarAgencyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Content Calendar Agency', (string) ContentCalendarAgencyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Content Calendar Agency', (string) ContentCalendarAgencyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Atlasfield', (string) ContentCalendarAgencyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) ContentCalendarAgencyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Content Calendar Agency', (string) ContentCalendarAgencySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Atlasfield', (string) ContentCalendarAgencyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
