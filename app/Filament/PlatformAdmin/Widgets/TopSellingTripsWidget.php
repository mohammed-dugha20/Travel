<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Widgets;

use App\Models\Booking;
use App\Models\TripInventory;
use Filament\Widgets\ChartWidget;

class TopSellingTripsWidget extends ChartWidget
{
    public function getHeading(): ?string
    {
        return __('⭐ Top Selling Trips');
    }

    public function getDescription(): ?string
    {
        return __('Most popular trips by booking count');
    }

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '400px';

    protected int|string|array $columnSpan = ['md' => 12, 'xl' => 6];

    protected string $color = 'success';

    protected function getData(): array
    {
        $topTrips = Booking::with('tripInventory.trip')
            ->selectRaw('trip_inventory_id, COUNT(*) as bookings_count')
            ->groupBy('trip_inventory_id')
            ->orderByDesc('bookings_count')
            ->limit(10)
            ->get();

        $labels = [];
        $counts = [];

        foreach ($topTrips as $tripData) {
            $tripInventory = $tripData->tripInventory;
            $trip = $tripInventory?->trip;
            $tripName = $trip ? $trip->title : 'Unknown Trip';
            $labels[] = $tripName . ' (ID: ' . $tripData->trip_inventory_id . ')';
            $counts[] = (int) $tripData->bookings_count;
        }

        return [
            'datasets' => [
                [
                    'label' => __('Bookings Count'),
                    'data' => $counts,
                    'backgroundColor' => [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                        'rgba(20, 184, 166, 0.8)',
                        'rgba(251, 146, 60, 0.8)',
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                    ],
                    'borderColor' => [
                        'rgb(16, 185, 129)',
                        'rgb(59, 130, 246)',
                        'rgb(245, 158, 11)',
                        'rgb(239, 68, 68)',
                        'rgb(139, 92, 246)',
                        'rgb(236, 72, 153)',
                        'rgb(20, 184, 166)',
                        'rgb(251, 146, 60)',
                        'rgb(99, 102, 241)',
                        'rgb(168, 85, 247)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                        'precision' => 0,
                    ],
                    'grid' => [
                        'color' => 'rgba(0, 0, 0, 0.05)',
                    ],
                ],
                'y' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
                'tooltip' => [
                    'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                    'padding' => 12,
                    'titleFont' => [
                        'size' => 14,
                        'weight' => 'bold',
                    ],
                    'bodyFont' => [
                        'size' => 13,
                    ],
                ],
            ],
            'maintainAspectRatio' => true,
        ];
    }

    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->hasRole('platform_admin');
    }
}

