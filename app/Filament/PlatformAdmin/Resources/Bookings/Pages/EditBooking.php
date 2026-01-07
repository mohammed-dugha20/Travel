<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Bookings\Pages;

use App\Filament\PlatformAdmin\Resources\Bookings\BookingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBooking extends EditRecord
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}






