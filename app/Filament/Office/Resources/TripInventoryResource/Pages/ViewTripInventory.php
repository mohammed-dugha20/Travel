<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\TripInventoryResource\Pages;

use App\Filament\Office\Resources\TripInventoryResource;
use Filament\Resources\Pages\ViewRecord;

class ViewTripInventory extends ViewRecord
{
    protected static string $resource = TripInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}




