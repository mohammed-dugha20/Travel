<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\TripInventoryResource\Pages;

use App\Filament\Office\Resources\TripInventoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTripInventories extends ListRecords
{
    protected static string $resource = TripInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}






