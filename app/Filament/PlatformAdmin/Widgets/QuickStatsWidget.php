<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Widgets;

use App\Models\Booking;
use App\Models\Office;
use App\Models\Trip;
use App\Models\User;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class QuickStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $totalBookings = Booking::count();
        $todayBookings = Booking::whereDate('created_at', today())->count();
        $totalUsers = User::count();
        $totalTrips = Trip::count();

        $yesterdayBookings = Booking::whereDate('created_at', today()->subDay())->count();
        $bookingChange = $yesterdayBookings > 0
            ? round((($todayBookings - $yesterdayBookings) / $yesterdayBookings) * 100, 1)
            : 0;

        // Calculate Platform Profit (Real Revenue)
        $todayRevenue = \App\Models\Payment::where('payment_type', 'platform_admin_profit')
            ->whereDate('created_at', today())
            ->sum('amount');

        $yesterdayRevenue = \App\Models\Payment::where('payment_type', 'platform_admin_profit')
            ->whereDate('created_at', today()->subDay())
            ->sum('amount');

        $revenueChange = $yesterdayRevenue > 0
            ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 1)
            : 0;

        return [
            Stat::make(__('Total Bookings'), number_format($totalBookings))
                ->description($todayBookings . ' ' . __('new today'))
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->color('success')
                ->chart($this->getBookingsChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-l-4 border-green-500',
                ]),

            Stat::make(__('Active Trips'), number_format($totalTrips))
                ->description(__('Available for booking'))
                ->descriptionIcon('heroicon-m-map', IconPosition::Before)
                ->color('info')
                ->chart($this->getTripsChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 border-l-4 border-blue-500',
                ]),

            Stat::make(__('Total Users'), number_format($totalUsers))
                ->description(__('Platform registered users'))
                ->descriptionIcon('heroicon-m-users', IconPosition::Before)
                ->color('warning')
                ->chart($this->getUsersChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 border-l-4 border-amber-500',
                ]),

            Stat::make(__('Today\'s Platform Profit'), '$' . number_format((float) $todayRevenue, 2))
                ->description($revenueChange >= 0 ? '+' . $revenueChange . '% ' . __('from yesterday') : $revenueChange . '% ' . __('from yesterday'))
                ->descriptionIcon($revenueChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down', IconPosition::Before)
                ->color($revenueChange >= 0 ? 'success' : 'danger')
                ->chart($this->getRevenueChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 border-l-4 border-purple-500',
                ]),
        ];
    }

    protected function getBookingsChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Booking::whereDate('created_at', $date)->count();
            $data[] = $count;
        }
        return $data;
    }

    protected function getTripsChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Trip::whereDate('created_at', $date)->count();
            $data[] = $count;
        }
        return $data;
    }

    protected function getUsersChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = User::whereDate('created_at', $date)->count();
            $data[] = $count;
        }
        return $data;
    }

    protected function getRevenueChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $revenue = \App\Models\Payment::where('payment_type', 'platform_admin_profit')
                ->whereDate('created_at', $date)
                ->sum('amount') ?? 0;
            $data[] = $revenue;
        }
        return $data;
    }

    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->hasRole('platform_admin');
    }
}

