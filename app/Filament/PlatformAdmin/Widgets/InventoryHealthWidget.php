<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Widgets;

use App\Models\Trip;
use App\Models\TripInventory;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InventoryHealthWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    protected function getStats(): array
    {
        $activeTrips = Trip::where('status', 'active')->count();
        $totalAvailableSeats = TripInventory::sum('available_seats') ?? 0;
        $totalSeats = TripInventory::sum('total_seats') ?? 0;
        $bookedSeats = $totalSeats - $totalAvailableSeats;

        $occupancyRate = $totalSeats > 0
            ? round(($bookedSeats / $totalSeats) * 100, 1)
            : 0;

        $color = match (true) {
            $occupancyRate >= 80 => 'success',
            $occupancyRate >= 50 => 'warning',
            default => 'info'
        };

        return [
            Stat::make(__('🪑 Available Seats'), number_format((int) $totalAvailableSeats))
                ->description($occupancyRate . '% ' . __('occupancy rate') . ' (' . number_format($bookedSeats) . ' ' . __('booked') . ')')
                ->descriptionIcon('heroicon-m-chart-pie')
                ->color($color)
                ->chart($this->getAvailableSeatsChartData())
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-teal-50 to-cyan-50 dark:from-teal-900/20 dark:to-cyan-900/20 ring-2 ring-teal-200 dark:ring-teal-800',
                ]),
        ];
    }

    protected function getActiveTripsChartData(): array
    {
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $trips = Trip::where('status', 'active')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $data[] = $trips;
        }

        return $data;
    }

    protected function getAvailableSeatsChartData(): array
    {
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $seats = TripInventory::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('available_seats') ?? 0;
            $data[] = $seats;
        }

        return $data;
    }

    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->hasRole('platform_admin');
    }
}

