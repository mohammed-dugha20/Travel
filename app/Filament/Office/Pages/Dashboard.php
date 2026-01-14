<?php

declare(strict_types=1);

namespace App\Filament\Office\Pages;

use App\Filament\Office\Widgets\OfficeRecentBookingsWidget;
use App\Filament\Office\Widgets\OfficeRevenueChartWidget;
use App\Filament\Office\Widgets\OfficeStatsOverviewWidget;
use App\Filament\Office\Widgets\OfficePaymentStatsWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use BackedEnum;

class Dashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $title = 'Office Dashboard';

    public static function getNavigationLabel(): string
    {
        return __('Dashboard');
    }

    public function getTitle(): string
    {
        return __('Office Dashboard');
    }

    public function getWidgets(): array
    {
        return [
            OfficeStatsOverviewWidget::class,
            OfficePaymentStatsWidget::class,
            OfficeRevenueChartWidget::class,
            OfficeRecentBookingsWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
        ];
    }
}

