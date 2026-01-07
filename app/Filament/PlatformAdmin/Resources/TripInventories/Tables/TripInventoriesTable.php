<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\TripInventories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TripInventoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('ID'))
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('trip.title')
                    ->label(__('Trip'))
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->icon('heroicon-o-map')
                    ->weight('medium'),

                TextColumn::make('trip.office.name')
                    ->label(__('Agency'))
                    ->searchable()
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-o-building-office')
                    ->toggleable(),

                TextColumn::make('start_date')
                    ->label(__('Start Date'))
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->icon('heroicon-o-calendar'),

                TextColumn::make('end_date')
                    ->label(__('End Date'))
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        'canceled' => 'danger',
                        default => 'info',
                    })
                    ->formatStateUsing(fn(string $state): string => ucfirst($state))
                    ->sortable(),

                TextColumn::make('total_seats')
                    ->label(__('Total Seats'))
                    ->badge()
                    ->color('blue')
                    ->icon('heroicon-o-users')
                    ->sortable(),

                TextColumn::make('available_seats')
                    ->label(__('Available'))
                    ->badge()
                    ->color(fn(int $state, $record): string => $state === 0 ? 'danger' : ($state < $record->total_seats * 0.3 ? 'warning' : 'success'))
                    ->icon('heroicon-o-ticket')
                    ->sortable(),


                TextColumn::make('bookings_count')
                    ->label(__('Bookings'))
                    ->counts('bookings')
                    ->badge()
                    ->color('purple')
                    ->icon('heroicon-o-shopping-bag')
                    ->sortable(),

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
                SelectFilter::make('status')
                    ->label(__('Status'))
                    ->options([
                        'draft' => __('Draft'),
                        'published' => __('Published'),
                        'canceled' => __('Canceled'),
                    ])
                    ->multiple(),

                SelectFilter::make('trip_id')
                    ->label(__('Trip'))
                    ->relationship('trip', 'title')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('availability')
                    ->label(__('Availability'))
                    ->options([
                        'available' => __('Has Available Seats'),
                        'full' => __('Fully Booked'),
                    ])
                    ->query(function ($query, array $data) {
                        return match ($data['value'] ?? null) {
                            'available' => $query->where('available_seats', '>', 0),
                            'full' => $query->where('available_seats', '=', 0),
                            default => $query,
                        };
                    }),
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
            ->defaultSort('start_date', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}






