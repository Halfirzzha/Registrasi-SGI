<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\RecentVendorsTable;
use App\Filament\Widgets\VendorOverviewStats;
use App\Filament\Widgets\VendorStatusBarChart;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\Widget;
use Filament\Widgets\WidgetConfiguration;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard Backoffice';

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    /**
     * @return array<class-string<Widget> | WidgetConfiguration>
     */
    public function getWidgets(): array
    {
        return [
            VendorOverviewStats::class,
            VendorStatusBarChart::class,
            RecentVendorsTable::class,
        ];
    }

    public function getColumns(): int | array
    {
        return [
            'md' => 2,
            'xl' => 2,
        ];
    }
}
