<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Widgets;

use App\Models\Booking;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalRevenueWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = ['sm' => 12, 'md' => 6, 'xl' => 4];

    protected function getStats(): array
    {
        $totalRevenue = Booking::sum('total_amount') ?? 0;
        $lastMonthRevenue = Booking::whereBetween('created_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth()
        ])->sum('total_amount') ?? 0;

        $growth = $lastMonthRevenue > 0
            ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : 0;

        return [
            Stat::make(__('💰 Total Revenue'), '$' . number_format((float) $totalRevenue, 2))
                ->description($growth >= 0 ? __('Up') . ' ' . abs($growth) . '% ' . __('from last month') : __('Down') . ' ' . abs($growth) . '% ' . __('from last month'))
                ->descriptionIcon($growth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color('success')
                ->chart($this->getRevenueChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-emerald-50 to-green-50 dark:from-emerald-900/20 dark:to-green-900/20 ring-2 ring-emerald-200 dark:ring-emerald-800',
                ]),
        ];
    }

    protected function getRevenueChartData(): array
    {
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Booking::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_amount') ?? 0;
            $data[] = $revenue;
        }

        return $data;
    }

    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->hasRole('platform_admin');
    }
}

