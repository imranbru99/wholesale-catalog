<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleCatalogRecord;
use App\Models\WholesaleCatalogParty;
use App\Models\WholesaleCatalogCash;
use App\Models\WholesaleCatalogCrew;
use App\Models\WholesaleCatalogSupply;
use App\Models\WholesaleCatalogDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Catalog', (string) WholesaleCatalogRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Catalog', (string) WholesaleCatalogParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Driftdock', (string) WholesaleCatalogCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) WholesaleCatalogCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Catalog', (string) WholesaleCatalogSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Driftdock', (string) WholesaleCatalogDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}
