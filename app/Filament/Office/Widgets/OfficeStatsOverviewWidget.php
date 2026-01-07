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
        $officeId = auth()->user()->office?->id;

        if (!$officeId) {
            return [];
        }

        // Total Bookings (this month)
        $totalBookingsThisMonth = Booking::where('booking_office_id', $officeId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Total Revenue (this month)
        $totalRevenueThisMonth = Booking::where('booking_office_id', $officeId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        // Pending Earnings (from Payments)
        $pendingCommissions = \App\Models\Payment::where('recipient_office_id', $officeId)
            ->where('is_paid', false)
            ->sum('amount');

        // Available Trip Seats (from office's trips)
        $availableSeats = TripInventory::whereHas('trip', function ($query) use ($officeId) {
            $query->where('office_id', $officeId);
        })
            ->where('status', 'published')
            ->sum('available_seats');

        return [
            Stat::make('Bookings This Month', $totalBookingsThisMonth)
                ->description('Total bookings made this month')
                ->descriptionIcon('heroicon-m-ticket')
                ->color('success')
                ->chart([7, 12, 18, 15, 22, 30, $totalBookingsThisMonth]),

            Stat::make('Revenue This Month', '$' . number_format((int)$totalRevenueThisMonth, 2))
                ->description('Total revenue generated this month')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success')
                ->chart([1200, 1800, 2400, 2800, 3200, 3600, $totalRevenueThisMonth]),

            Stat::make('Pending Earnings', '$' . number_format((int)$pendingCommissions, 2))
                ->description('Unpaid commission amount')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            Stat::make('Available Seats', $availableSeats)
                ->description('Total available seats across all trips')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }
}






