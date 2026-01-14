<?php

declare(strict_types=1);

namespace App\Filament\Office\Widgets;

use App\Filament\Office\Resources\BookingResource;
use App\Filament\Office\Resources\MyBookingResource;
use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class OfficeRecentBookingsWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $office = auth()->user()?->office;

        // If no office, return empty table
        if (!$office) {
            return $table
                ->query(Booking::query()->whereRaw('1 = 0')) // Empty query
                ->columns([
                    TextColumn::make('message')
                        ->label('Notice')
                        ->default('No office associated with this account'),
                ])
                ->heading('Recent Bookings')
                ->description('Unable to load bookings');
        }

        return $table
            ->query(
                Booking::query()
                    ->where('booking_office_id', $office->id)
                    ->with(['tripInventory.trip', 'bookingSeats.customer', 'status'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                    TextColumn::make('id')
                        ->label('ID')
                        ->sortable(),

                    TextColumn::make('tripInventory.trip.title')
                        ->label('Trip')
                        ->limit(30)
                        ->sortable(),

                    TextColumn::make('customer_name')
                        ->label('Customer')
                        ->getStateUsing(function (Booking $record): string {
                            $primaryCustomer = $record->primaryCustomer();
                            if ($primaryCustomer) {
                                return $primaryCustomer->first_name . ' ' . $primaryCustomer->last_name;
                            }
                            return 'N/A';
                        }),

                    TextColumn::make('number_of_seats')
                        ->label('Seats')
                        ->sortable(),

                    TextColumn::make('total_amount')
                        ->label('Amount')
                        ->money('USD')
                        ->sortable(),

                    TextColumn::make('status.name')
                        ->label('Status')
                        ->badge()
                        ->color(fn(string $state): string => match ($state) {
                            'Pending' => 'warning',
                            'Confirmed' => 'success',
                            'Cancelled' => 'danger',
                            default => 'gray',
                        }),

                    TextColumn::make('created_at')
                        ->label('Booked On')
                        ->dateTime('M d, Y H:i')
                        ->sortable(),
                ])
            ->actions([
                    Action::make('view')
                        ->url(fn(Booking $record): string => BookingResource::getUrl('view', ['record' => $record]))
                        ->icon('heroicon-m-eye'),
                ])
            ->heading('Recent Bookings')
            ->description('Last 10 bookings from your office');
    }
}

