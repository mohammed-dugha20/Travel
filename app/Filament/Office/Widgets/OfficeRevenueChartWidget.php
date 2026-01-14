<?php

declare(strict_types=1);

namespace App\Filament\Office\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class OfficeRevenueChartWidget extends ChartWidget
{
    protected ?string $heading = 'Revenue Over Last 30 Days';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $office = auth()->user()?->office;

        if (!$office) {
            return [
                'datasets' => [
                    [
                        'label' => 'Revenue',
                        'data' => [],
                    ],
                ],
                'labels' => [],
            ];
        }

        $officeId = $office->id;
        $data = [];
        $labels = [];

        // Get revenue for the last 30 days
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('M d');

            $revenue = Booking::where('booking_office_id', $officeId)
                ->whereDate('created_at', $date)
                ->sum('total_amount') ?? 0;

            $data[] = (float) $revenue;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $data,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}

