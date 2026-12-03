<?php

namespace App\Filament\DeskWidgets;

use App\Models\ApprovalProfessionalRecord;
use App\Models\ApprovalProfessionalParty;
use App\Models\ApprovalProfessionalCash;
use App\Models\ApprovalProfessionalCrew;
use App\Models\ApprovalProfessionalSupply;
use App\Models\ApprovalProfessionalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Approval Professional', (string) ApprovalProfessionalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Approval Professional', (string) ApprovalProfessionalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Beacongate', (string) ApprovalProfessionalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) ApprovalProfessionalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Approval Professional', (string) ApprovalProfessionalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beacongate', (string) ApprovalProfessionalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
