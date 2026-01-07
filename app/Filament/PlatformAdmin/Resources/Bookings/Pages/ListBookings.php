<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Bookings\Pages;

use App\Filament\PlatformAdmin\Resources\Bookings\BookingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBookings extends ListRecords
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}






