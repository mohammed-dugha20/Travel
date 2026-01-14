<?php

declare(strict_types=1);

namespace App\Filament\Office\Widgets;

use App\Models\Booking;

use App\Models\TripInventory;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OfficeStatsOverviewWidget extends BaseWidget
{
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

        // Total Bookings (this month)
        $totalBookingsThisMonth = Booking::where('booking_office_id', $officeId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Get last 7 days of bookings for chart
        $bookingsChartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Booking::where('booking_office_id', $officeId)
                ->whereDate('created_at', $date)
                ->count();
            $bookingsChartData[] = $count;
        }

        // Total Revenue (this month)
        $totalRevenueThisMonth = Booking::where('booking_office_id', $officeId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount') ?? 0;

        // Get last 7 days of revenue for chart
        $revenueChartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $revenue = Booking::where('booking_office_id', $officeId)
                ->whereDate('created_at', $date)
                ->sum('total_amount') ?? 0;
            $revenueChartData[] = (float) $revenue;
        }

        // Pending Earnings (from Payments where this office is the recipient)
        // Filter by payment types that are relevant to the office
        $pendingCommissions = \App\Models\Payment::where('recipient_office_id', $officeId)
            ->whereIn('payment_type', ['booking_office_profit', 'service_office_profit'])
            ->where('is_paid', false)
            ->sum('amount') ?? 0;

        // Total Paid Earnings (for comparison)
        $paidEarnings = \App\Models\Payment::where('recipient_office_id', $officeId)
            ->whereIn('payment_type', ['booking_office_profit', 'service_office_profit'])
            ->where('is_paid', true)
            ->sum('amount') ?? 0;

        // Available Trip Seats (from office's trips)
        $availableSeats = TripInventory::whereHas('trip', function ($query) use ($officeId) {
            $query->where('office_id', $officeId);
        })
            ->where('status', 'published')
            ->sum('available_seats') ?? 0;

        return [
            Stat::make('Bookings This Month', $totalBookingsThisMonth)
                ->description('Total bookings made this month')
                ->descriptionIcon('heroicon-m-ticket')
                ->color('success')
                ->chart($bookingsChartData),

            Stat::make('Revenue This Month', '$' . number_format((float) $totalRevenueThisMonth, 2))
                ->description('Total revenue generated this month')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success')
                ->chart($revenueChartData),

            Stat::make('Pending Earnings', '$' . number_format((float) $pendingCommissions, 2))
                ->description('Unpaid commissions & service fees')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            Stat::make('Available Seats', $availableSeats)
                ->description('Total available seats across all trips')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }
}






