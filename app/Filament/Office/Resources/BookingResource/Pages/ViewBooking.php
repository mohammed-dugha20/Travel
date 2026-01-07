<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\BookingResource\Pages;

use App\Filament\Office\Resources\BookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBooking extends ViewRecord
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}






