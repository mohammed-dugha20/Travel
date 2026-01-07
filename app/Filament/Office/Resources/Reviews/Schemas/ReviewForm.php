<?php

namespace App\Filament\Office\Resources\Reviews\Schemas;

use App\Models\Booking;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('booking_id')
                    ->label(__('Booking'))
                    ->relationship(
                        name: 'booking',
                        titleAttribute: 'id',
                        modifyQueryUsing: fn(Builder $query) =>
                        $query->whereHas(
                            'bookingOffice',
                            fn(Builder $q) =>
                            $q->where('id', auth()->user()->office?->id)
                        )
                            ->whereDoesntHave('review') // Only show bookings without reviews
                            ->with(['tripInventory.trip.office'])
                    )
                    ->getOptionLabelFromRecordUsing(
                        fn(Booking $record) =>
                        __('Booking #') . $record->id . ' - ' .
                        $record->tripInventory->trip->title .
                        ' (' . __('Provider') . ': ' . $record->tripInventory->trip->office->name . ')'
                    )
                    ->required()
                    ->searchable()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $booking = Booking::with('tripInventory.trip.office')->find($state);
                            if ($booking) {
                                $set('reviewer_id', auth()->user()->office?->id);
                                $set('reviewed_id', $booking->tripInventory->trip->office_id);
                            }
                        }
                    }),

                Select::make('reviewer_id')
                    ->label(__('Reviewer Office'))
                    ->relationship('reviewer', 'name')
                    ->default(fn() => auth()->user()->office?->id)
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                Select::make('reviewed_id')
                    ->label(__('Reviewed Office (Provider)'))
                    ->relationship('reviewed', 'name')
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                Select::make('rating')
                    ->label(__('Rating'))
                    ->options([
                        1 => __('⭐ 1 - Poor'),
                        2 => __('⭐⭐ 2 - Fair'),
                        3 => __('⭐⭐⭐ 3 - Good'),
                        4 => __('⭐⭐⭐⭐ 4 - Very Good'),
                        5 => __('⭐⭐⭐⭐⭐ 5 - Excellent'),
                    ])
                    ->required()
                    ->native(false),

                Textarea::make('comment')
                    ->label(__('Review Comment'))
                    ->rows(4)
                    ->columnSpanFull()
                    ->placeholder(__('Share your experience with this office...')),
            ]);
    }
}
