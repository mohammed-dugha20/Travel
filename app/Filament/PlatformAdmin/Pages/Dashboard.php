<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Pages;
use BackedEnum;
use App\Filament\PlatformAdmin\Widgets\BookingsChartWidget;
use App\Filament\PlatformAdmin\Widgets\InventoryHealthWidget;
use App\Filament\PlatformAdmin\Widgets\PaymentVerificationStatusWidget;
use App\Filament\PlatformAdmin\Widgets\TopPerformingOfficesWidget;
use App\Filament\PlatformAdmin\Widgets\TopSellingTripsWidget;
use App\Filament\PlatformAdmin\Widgets\TotalCommissionsOwedWidget;
use App\Filament\PlatformAdmin\Widgets\TotalOfficesWidget;
use App\Filament\PlatformAdmin\Widgets\TotalRevenueWidget;
use App\Filament\PlatformAdmin\Widgets\QuickStatsWidget;
use App\Filament\PlatformAdmin\Widgets\RecentBookingsWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\AccountWidget;

class Dashboard extends BaseDashboard
{
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-home';

    public static function getNavigationLabel(): string
    {
        return __('Dashboard');
    }

    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return __('Dashboard');
    }

    public function getColumns(): int|array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
            'xl' => 12,
        ];
    }

    public function getWidgets(): array
    {
        return [
            AccountWidget::class,
            QuickStatsWidget::class,
            TotalRevenueWidget::class,
            TotalCommissionsOwedWidget::class,
            InventoryHealthWidget::class,
            TopPerformingOfficesWidget::class,
            TopSellingTripsWidget::class,
            BookingsChartWidget::class,
            TotalOfficesWidget::class,
            PaymentVerificationStatusWidget::class,
            RecentBookingsWidget::class,
        ];
    }
}

