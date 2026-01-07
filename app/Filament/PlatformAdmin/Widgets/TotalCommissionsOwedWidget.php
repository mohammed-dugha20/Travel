<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Widgets;

use App\Models\Payment;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalCommissionsOwedWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = ['sm' => 12, 'md' => 6, 'xl' => 4];

    protected function getStats(): array
    {
        // Calculate pending (unpaid) platform profit
        $pendingPlatformProfit = Payment::where('payment_type', 'platform_admin_profit')
            ->where('is_paid', false)
            ->sum('amount') ?? 0;

        // Calculate realized (paid) platform profit
        $realizedPlatformProfit = Payment::where('payment_type', 'platform_admin_profit')
            ->where('is_paid', true)
            ->sum('amount') ?? 0;

        $totalPotentialProfit = $pendingPlatformProfit + $realizedPlatformProfit;

        $percentagePending = $totalPotentialProfit > 0
            ? round(($pendingPlatformProfit / $totalPotentialProfit) * 100, 1)
            : 0;

        $pendingCount = Payment::where('payment_type', 'platform_admin_profit')
            ->where('is_paid', false)
            ->count();

        return [
            Stat::make(__('💰 Pending Platform Profit'), '$' . number_format((float) $pendingPlatformProfit, 2))
                ->description($pendingCount . ' ' . __('pending payments') . ' (' . $percentagePending . '% ' . __('of total') . ')')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart($this->getProfitChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-amber-50 to-yellow-50 dark:from-amber-900/20 dark:to-yellow-900/20 ring-2 ring-amber-200 dark:ring-amber-800',
                ]),
        ];
    }

    protected function getProfitChartData(): array
    {
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $profit = Payment::where('payment_type', 'platform_admin_profit')
                ->where('is_paid', false)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount') ?? 0;
            $data[] = $profit;
        }

        return $data;
    }

    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->hasRole('platform_admin');
    }
}

