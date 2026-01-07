<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PaymentsTable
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

                TextColumn::make('payment_type')
                    ->label(__('Payment Type'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'booking_office_profit' => 'success',
                        'platform_admin_profit' => 'warning',
                        'service_office_profit' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'booking_office_profit' => __('Booking Office'),
                        'platform_admin_profit' => __('Platform Admin'),
                        'service_office_profit' => __('Service Office'),
                        default => $state,
                    })
                    ->sortable()
                    ->searchable(),

                TextColumn::make('booking.id')
                    ->label(__('Booking ID'))
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-ticket')
                    ->url(fn($record) => route('filament.platform-admin.resources.bookings.edit', ['record' => $record->booking_id]))
                    ->color('info'),

                TextColumn::make('booking.tripInventory.trip.title')
                    ->label(__('Trip'))
                    ->searchable()
                    ->limit(25)
                    ->icon('heroicon-o-map')
                    ->toggleable(),

                TextColumn::make('booking.bookingOffice.name')
                    ->label(__('Booking Agency'))
                    ->searchable()
                    ->badge()
                    ->color('purple')
                    ->icon('heroicon-o-building-office')
                    ->toggleable(),

                TextColumn::make('recipientOffice.name')
                    ->label(__('Recipient'))
                    ->searchable()
                    ->badge()
                    ->color('cyan')
                    ->icon('heroicon-o-user-circle')
                    ->default(__('Platform Admin'))
                    ->toggleable(),

                TextColumn::make('amount')
                    ->label(__('Amount'))
                    ->money('USD')
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-currency-dollar'),

                TextColumn::make('payment_method')
                    ->label(__('Method'))
                    ->searchable()
                    ->badge()
                    ->color(fn(string $state): string => match (strtolower($state)) {
                        'onsite cash', 'cash' => 'success',
                        'wallet transfer', 'wallet' => 'purple',
                        'card' => 'blue',
                        default => 'gray',
                    })
                    ->icon('heroicon-o-credit-card')
                    ->toggleable(),

                IconColumn::make('is_paid')
                    ->label(__('Status'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable()
                    ->action(
                        Action::make('togglePaid')
                            ->label(fn($record) => $record->is_paid ? __('Mark as Unpaid') : __('Mark as Paid'))
                            ->requiresConfirmation()
                            ->action(function ($record) {
                                $record->update([
                                    'is_paid' => !$record->is_paid,
                                    'paid_at' => !$record->is_paid ? now() : null,
                                ]);
                            })
                    ),

                TextColumn::make('paid_at')
                    ->label(__('Paid At'))
                    ->dateTime()
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('transaction_id')
                    ->label(__('Transaction ID'))
                    ->searchable()
                    ->copyable()
                    ->default('N/A')
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime()
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(__('Updated'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('payment_type')
                    ->label(__('Payment Type'))
                    ->options([
                        'booking_office_profit' => __('Booking Office Profit'),
                        'platform_admin_profit' => __('Platform Admin Profit'),
                        'service_office_profit' => __('Service Office Profit'),
                    ]),

                TernaryFilter::make('is_paid')
                    ->label(__('Payment Status'))
                    ->placeholder(__('All Payments'))
                    ->trueLabel(__('Paid Only'))
                    ->falseLabel(__('Unpaid Only')),

                SelectFilter::make('payment_method')
                    ->label(__('Payment Method'))
                    ->options([
                        'Onsite Cash' => __('Onsite Cash'),
                        'Wallet Transfer' => __('Wallet Transfer'),
                        'Card' => __('Card'),
                    ]),

                SelectFilter::make('booking_office_id')
                    ->label(__('Booking Agency'))
                    ->relationship('booking.bookingOffice', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('recipient_office_id')
                    ->label(__('Recipient Office'))
                    ->relationship('recipientOffice', 'name')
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






