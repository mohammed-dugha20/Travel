<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\MyBookingResource\Pages;

use App\Filament\Office\Resources\MyBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;

class ViewMyBooking extends ViewRecord
{
    protected static string $resource = MyBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }

    protected function resolveRecord($key): Model
    {
        return static::getResource()::getEloquentQuery()
            ->with([
                'tripInventory.trip',
                'tripInventory.prices',
                'bookedByUser',
                'status',
                'paymentVerifiedBy',
                'bookingSeats.customer',
            ])
            ->findOrFail($key);
    }
}
