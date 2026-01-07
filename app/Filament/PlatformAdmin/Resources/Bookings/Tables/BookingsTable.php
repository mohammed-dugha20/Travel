<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Bookings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('ID'))
                    ->sortable()
                    ->weight('bold')
                    ->searchable(),

                TextColumn::make('tripInventory.trip.title')
                    ->label(__('Trip'))
                    ->searchable()
                    ->limit(25)
                    ->icon('heroicon-o-map')
                    ->weight('medium'),

                TextColumn::make('tripInventory.start_date')
                    ->label(__('Trip Date'))
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->icon('heroicon-o-calendar'),

                TextColumn::make('bookingOffice.name')
                    ->label(__('Booking Agency'))
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-o-building-office'),

                TextColumn::make('bookedByUser.name')
                    ->label(__('Booked By'))
                    ->searchable()
                    ->icon('heroicon-o-user')
                    ->default('N/A')
                    ->toggleable(),

                TextColumn::make('status.name')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn(string $state): string => match (strtolower($state)) {
                        'confirmed' => 'success',
                        'pending' => 'warning',
                        'cancelled', 'canceled' => 'danger',
                        'completed' => 'info',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('number_of_seats')
                    ->label(__('Seats'))
                    ->badge()
                    ->color('purple')
                    ->icon('heroicon-o-users')
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label(__('Amount'))
                    ->money('USD')
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-currency-dollar'),

                TextColumn::make('payments_count')
                    ->label(__('Payments'))
                    ->counts('payments')
                    ->badge()
                    ->color('green')
                    ->icon('heroicon-o-credit-card')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('invoice.invoice_number')
                    ->label(__('Invoice'))
                    ->searchable()
                    ->icon('heroicon-o-document-text')
                    ->default('N/A')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label(__('Created'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(__('Updated'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status_id')
                    ->label(__('Status'))
                    ->relationship('status', 'name')
                    ->multiple()
                    ->preload(),

                SelectFilter::make('booking_office_id')
                    ->label(__('Booking Agency'))
                    ->relationship('bookingOffice', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('trip_inventory_id')
                    ->label(__('Trip'))
                    ->relationship('tripInventory.trip', 'title')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}






