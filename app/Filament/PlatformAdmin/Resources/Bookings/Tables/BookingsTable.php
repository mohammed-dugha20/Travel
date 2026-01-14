<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Bookings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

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

                TextColumn::make('transaction_id')
                    ->label(__('Transaction ID'))
                    ->searchable()
                    ->icon('heroicon-o-hashtag')
                    ->copyable()
                    ->copyMessage(__('Transaction ID copied'))
                    ->default('N/A')
                    ->toggleable(),

                ImageColumn::make('payment_proof_path')
                    ->label(__('Payment Proof'))
                    ->disk('public')
                    ->height(40)
                    ->width(60)
                    ->defaultImageUrl(url('/images/no-image.png'))
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('payment_verified_at')
                    ->label(__('Payment Status'))
                    ->badge()
                    ->formatStateUsing(fn($state) => $state ? __('Verified') : __('Unverified'))
                    ->color(fn($state): string => $state ? 'success' : 'warning')
                    ->icon(fn($state): string => $state ? 'heroicon-o-check-circle' : 'heroicon-o-clock')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('paymentVerifiedBy.name')
                    ->label(__('Verified By'))
                    ->icon('heroicon-o-user-circle')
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

                TernaryFilter::make('payment_verified_at')
                    ->label(__('Payment Status'))
                    ->placeholder(__('All'))
                    ->trueLabel(__('Verified'))
                    ->falseLabel(__('Unverified'))
                    ->queries(
                        true: fn($query) => $query->whereNotNull('payment_verified_at'),
                        false: fn($query) => $query->whereNull('payment_verified_at'),
                    ),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('verifyPayment')
                    ->label(__('Verify Payment'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading(__('Verify Payment'))
                    ->modalDescription(__('Are you sure you want to mark this payment as verified?'))
                    ->modalSubmitActionLabel(__('Yes, Verify'))
                    ->hidden(fn($record) => $record->payment_verified_at !== null)
                    ->action(function ($record) {
                        $record->update([
                            'payment_verified_at' => now(),
                            'payment_verified_by' => auth()->id(),
                            'status_id' => 3
                        ]);

                        Notification::make()
                            ->success()
                            ->title(__('Payment Verified'))
                            ->body(__('Payment for booking #:id has been verified.', ['id' => $record->id]))
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    \Filament\Actions\BulkAction::make('verifyPayments')
                        ->label(__('Verify Payments'))
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading(__('Verify Selected Payments'))
                        ->modalDescription(__('Are you sure you want to mark the selected bookings as payment verified?'))
                        ->modalSubmitActionLabel(__('Yes, Verify All'))
                        ->action(function ($records) {
                            $count = 0;
                            foreach ($records as $record) {
                                if ($record->payment_verified_at === null) {
                                    $record->update([
                                        'payment_verified_at' => now(),
                                        'payment_verified_by' => auth()->id(),
                                        'status_id' => 3

                                    ]);
                                    $count++;
                                }
                            }

                            Notification::make()
                                ->success()
                                ->title(__('Payments Verified'))
                                ->body(__(':count payment(s) have been verified.', ['count' => $count]))
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}






