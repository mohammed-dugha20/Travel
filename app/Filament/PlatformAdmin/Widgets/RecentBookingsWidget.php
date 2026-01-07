<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Widgets;

use App\Models\Booking;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentBookingsWidget extends BaseWidget
{
    protected static ?int $sort = 10;

    protected int|string|array $columnSpan = 'full';

    protected function getTableHeading(): ?string
    {
        return __('📋 Recent Bookings');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()
                    ->with(['tripInventory.trip', 'bookingOffice', 'status', 'bookingSeats.customer'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('id')
                    ->label(__('ID'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-m-hashtag')
                    ->color('primary')
                    ->formatStateUsing(fn($state) => '#' . str_pad((string) $state, 5, '0', STR_PAD_LEFT)),

                TextColumn::make('tripInventory.trip.title')
                    ->label(__('Trip'))
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->icon('heroicon-m-map-pin')
                    ->color('info'),

                TextColumn::make('bookingSeats.customer.first_name')
                    ->label(__('Customer'))
                    ->formatStateUsing(function (Booking $record) {
                        $customer = $record->bookingSeats->first()?->customer;
                        if ($customer) {
                            return $customer->first_name . ' ' . $customer->last_name;
                        }
                        return 'N/A';
                    })
                    ->icon('heroicon-m-user')
                    ->default('N/A'),

                TextColumn::make('bookingOffice.name')
                    ->label(__('Office'))
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-m-building-office')
                    ->limit(25),

                TextColumn::make('number_of_seats')
                    ->label(__('Seats'))
                    ->sortable()
                    ->icon('heroicon-m-users')
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn($state) => $state . ' seat' . ($state > 1 ? 's' : '')),

                TextColumn::make('total_amount')
                    ->label(__('Amount'))
                    ->money('USD')
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-m-currency-dollar')
                    ->color('success'),

                TextColumn::make('status.name')
                    ->label(__('Status'))
                    ->badge()
                    ->icon(fn(Booking $record): string => match ($record->status?->name) {
                        'Pending' => 'heroicon-m-clock',
                        'Confirmed' => 'heroicon-m-check-circle',
                        'Cancelled' => 'heroicon-m-x-circle',
                        'Completed' => 'heroicon-m-check-badge',
                        default => 'heroicon-m-question-mark-circle',
                    })
                    ->color(fn(Booking $record): string => match ($record->status?->name) {
                        'Pending' => 'warning',
                        'Confirmed' => 'info',
                        'Cancelled' => 'danger',
                        'Completed' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label(__('Booked At'))
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->icon('heroicon-m-calendar')
                    ->color('gray')
                    ->since()
                    ->description(fn(Booking $record): string => $record->created_at->diffForHumans()),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->poll('30s')
            ->striped()
            ->emptyStateHeading(__('No bookings yet'))
            ->emptyStateDescription(__('Once you have bookings, they will appear here.'))
            ->emptyStateIcon('heroicon-o-bookmark');
    }

    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->hasRole('platform_admin');
    }
}

