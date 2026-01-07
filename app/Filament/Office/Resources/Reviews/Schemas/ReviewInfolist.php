<?php

namespace App\Filament\Office\Resources\Reviews\Schemas;

use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make(__('Review Details'))
                    ->schema([
                        TextEntry::make('booking.id')
                            ->label(__('Booking #')),

                        TextEntry::make('booking.tripInventory.trip.title')
                            ->label(__('Trip')),

                        TextEntry::make('reviewed.name')
                            ->label(__('Provider Office')),

                        TextEntry::make('rating')
                            ->label(__('Rating'))
                            ->formatStateUsing(fn(int $state): string => str_repeat('⭐', $state) . " ($state/5)"),

                        TextEntry::make('comment')
                            ->label(__('Review Comment'))
                            ->columnSpanFull(),

                        TextEntry::make('created_at')
                            ->label(__('Reviewed On'))
                            ->dateTime('M d, Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }
}
