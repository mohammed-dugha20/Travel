<?php

namespace App\Filament\Office\Resources\Reviews\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn(Builder $query) =>
                $query->where('reviewer_id', auth()->user()->office?->id)
                    ->with(['booking.tripInventory.trip', 'reviewer', 'reviewed'])
            )
            ->columns([
                TextColumn::make('booking.id')
                    ->label(__('Booking #'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('booking.tripInventory.trip.title')
                    ->label(__('Trip'))
                    ->sortable()
                    ->searchable()
                    ->limit(30),

                TextColumn::make('reviewed.name')
                    ->label(__('Provider Office'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('rating')
                    ->label(__('Rating'))
                    ->formatStateUsing(fn(int $state): string => str_repeat('⭐', $state))
                    ->sortable(),

                TextColumn::make('comment')
                    ->label(__('Comment'))
                    ->limit(50)
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label(__('Reviewed On'))
                    ->dateTime('M d, Y')
                    ->sortable(),
            ])
            ->filters([
                //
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
            ->defaultSort('created_at', 'desc');
    }
}
