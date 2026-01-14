<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\CustomerResource\Pages;

use App\Filament\Office\Resources\CustomerResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;

class ViewCustomer extends ViewRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    protected function resolveRecord($key): Model
    {
        return static::getResource()::getEloquentQuery()
            ->with([
                'bookingSeats',
            ])
            ->findOrFail($key);
    }
}






