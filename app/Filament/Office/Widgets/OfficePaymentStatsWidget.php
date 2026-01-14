<?php

declare(strict_types=1);

namespace App\Filament\Office\Widgets;

use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OfficePaymentStatsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected function getStats(): array
    {
        $office = auth()->user()?->office;

        // Return empty array if no office is associated
        if (!$office) {
            return [
                Stat::make('No Office', 'N/A')
                    ->description('No office associated with this account')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color('danger'),
            ];
        }

        $officeId = $office->id;

        // Total Payments Received (all time where this office is recipient)
        $totalPaymentsReceived = Payment::where('recipient_office_id', $officeId)
            ->whereIn('payment_type', ['booking_office_profit', 'service_office_profit'])
            ->sum('amount') ?? 0;

        // Payments This Month
        $paymentsThisMonth = Payment::where('recipient_office_id', $officeId)
            ->whereIn('payment_type', ['booking_office_profit', 'service_office_profit'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount') ?? 0;

        // Paid Payments Count
        $paidPaymentsCount = Payment::where('recipient_office_id', $officeId)
            ->whereIn('payment_type', ['booking_office_profit', 'service_office_profit'])
            ->where('is_paid', true)
            ->count();

        // Unpaid Payments Count
        $unpaidPaymentsCount = Payment::where('recipient_office_id', $officeId)
            ->whereIn('payment_type', ['booking_office_profit', 'service_office_profit'])
            ->where('is_paid', false)
            ->count();

        // Get last 7 days of payments for chart
        $paymentsChartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $amount = Payment::where('recipient_office_id', $officeId)
                ->whereIn('payment_type', ['booking_office_profit', 'service_office_profit'])
                ->whereDate('created_at', $date)
                ->sum('amount') ?? 0;
            $paymentsChartData[] = (float) $amount;
        }

        return [
            Stat::make('Total Earnings', '$' . number_format((float) $totalPaymentsReceived, 2))
                ->description('All-time earnings from commissions & fees')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->chart($paymentsChartData),

            Stat::make('Earnings This Month', '$' . number_format((float) $paymentsThisMonth, 2))
                ->description('Earnings generated this month')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('info'),

            Stat::make('Paid Payments', $paidPaymentsCount)
                ->description('Number of completed payments')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Pending Payments', $unpaidPaymentsCount)
                ->description('Number of unpaid payments')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
