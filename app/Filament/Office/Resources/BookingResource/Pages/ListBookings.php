<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\BookingResource\Pages;

use App\Filament\Office\Resources\BookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookings extends ListRecords
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('create_booking')
                ->label('New Onsite Booking')
                ->icon('heroicon-o-plus')
                ->url(route('filament.office.pages.onsite-booking'))
                ->color('primary'),
        ];
    }
}






