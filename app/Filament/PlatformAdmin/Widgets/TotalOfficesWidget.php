<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Widgets;

use App\Models\Office;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalOfficesWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 8;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $totalOffices = Office::count();
        $approvedOffices = Office::where('status', 'approved')->count();
        $pendingOffices = Office::where('status', 'pending')->count();
        $rejectedOffices = Office::where('status', 'rejected')->count();

        $percentageApproved = $totalOffices > 0
            ? round(($approvedOffices / $totalOffices) * 100, 1)
            : 0;

        $percentagePending = $totalOffices > 0
            ? round(($pendingOffices / $totalOffices) * 100, 1)
            : 0;

        return [
            Stat::make(__('🏢 Total Offices'), number_format($totalOffices))
                ->description(__('All registered travel agencies'))
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('primary')
                ->chart($this->getOfficesChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-indigo-50 to-blue-50 dark:from-indigo-900/20 dark:to-blue-900/20 ring-2 ring-indigo-200 dark:ring-indigo-800',
                ]),

            Stat::make(__('✅ Approved Offices'), number_format($approvedOffices))
                ->description($percentageApproved . '% ' . __('approval rate'))
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success')
                ->chart($this->getApprovedOfficesChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 ring-2 ring-green-200 dark:ring-green-800',
                ]),

            Stat::make(__('⏳ Pending Review'), number_format($pendingOffices))
                ->description($percentagePending . '% ' . __('awaiting approval') . ($rejectedOffices > 0 ? ' (' . $rejectedOffices . ' ' . __('rejected') . ')' : ''))
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart($this->getPendingOfficesChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-orange-50 to-amber-50 dark:from-orange-900/20 dark:to-amber-900/20 ring-2 ring-orange-200 dark:ring-orange-800',
                ]),
        ];
    }

    protected function getOfficesChartData(): array
    {
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $offices = Office::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $data[] = $offices;
        }

        return $data;
    }

    protected function getApprovedOfficesChartData(): array
    {
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $offices = Office::where('status', 'approved')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $data[] = $offices;
        }

        return $data;
    }

    protected function getPendingOfficesChartData(): array
    {
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $offices = Office::where('status', 'pending')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $data[] = $offices;
        }

        return $data;
    }

    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->hasRole('platform_admin');
    }
}

