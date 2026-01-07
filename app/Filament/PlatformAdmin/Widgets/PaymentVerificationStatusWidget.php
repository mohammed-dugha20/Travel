<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;

class PaymentVerificationStatusWidget extends ChartWidget
{
    public function getHeading(): ?string
    {
        return __('✅ Payment Status');
    }

    public function getDescription(): ?string
    {
        return __('Paid vs Unpaid payments');
    }

    protected static ?int $sort = 9;

    protected ?string $maxHeight = '350px';

    protected int|string|array $columnSpan = [
        'md' => 12,
        'xl' => 4,
    ];

    protected string $color = 'info';

    protected function getData(): array
    {
        $paidCount = Payment::where('is_paid', true)->count();
        $unpaidCount = Payment::where('is_paid', false)->count();
        $totalPayments = $paidCount + $unpaidCount;

        $paidPercentage = $totalPayments > 0
            ? round(($paidCount / $totalPayments) * 100, 1)
            : 0;

        $unpaidPercentage = $totalPayments > 0
            ? round(($unpaidCount / $totalPayments) * 100, 1)
            : 0;

        return [
            'datasets' => [
                [
                    'label' => __('Payments'),
                    'data' => [$paidCount, $unpaidCount],
                    'backgroundColor' => [
                        'rgba(16, 185, 129, 0.8)', // Green for Paid
                        'rgba(239, 68, 68, 0.8)',  // Red for Unpaid
                    ],
                    'borderColor' => [
                        'rgb(16, 185, 129)',
                        'rgb(239, 68, 68)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => [
                __('Paid') . ' (' . $paidPercentage . '%)',
                __('Unpaid') . ' (' . $unpaidPercentage . '%)',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 15,
                        'font' => [
                            'size' => 12,
                            'weight' => 'bold',
                        ],
                    ],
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
                        'label' => 'function(context) { 
                            let label = context.label || "";
                            let value = context.parsed || 0;
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let percentage = ((value / total) * 100).toFixed(1);
                            return label + ": " + value + " payments (" + percentage + "%)";
                        }',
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

