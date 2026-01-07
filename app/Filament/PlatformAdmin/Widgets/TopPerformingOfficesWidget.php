<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Widgets;

use App\Models\Booking;
use App\Models\Office;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class TopPerformingOfficesWidget extends ChartWidget
{
    public function getHeading(): ?string
    {
        return __('🏆 Top Performing Offices');
    }

    public function getDescription(): ?string
    {
        return __('Highest revenue generating offices');
    }

    protected static ?int $sort = 1;

    protected ?string $maxHeight = '400px';

    protected int|string|array $columnSpan = ['md' => 12, 'xl' => 6];

    protected string $color = 'warning';

    protected function getData(): array
    {
        $topOffices = Booking::with('bookingOffice')
            ->selectRaw('booking_office_id, SUM(total_amount) as total_revenue')
            ->groupBy('booking_office_id')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get();

        $labels = [];
        $revenues = [];

        foreach ($topOffices as $officeData) {
            $office = $officeData->bookingOffice;
            $labels[] = $office ? $office->name : 'Unknown Office';
            $revenues[] = (float) $officeData->total_revenue;
        }

        return [
            'datasets' => [
                [
                    'label' => __('Total Revenue (USD)'),
                    'data' => $revenues,
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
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
                        'rgb(59, 130, 246)',
                        'rgb(16, 185, 129)',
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
                        'callback' => 'function(value) { return "$" + value.toLocaleString(); }',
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
                    'callbacks' => [
                        'label' => 'function(context) { return "Revenue: $" + context.parsed.x.toLocaleString(); }',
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

