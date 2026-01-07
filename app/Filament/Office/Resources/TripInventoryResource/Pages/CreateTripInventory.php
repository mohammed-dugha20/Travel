<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\TripInventoryResource\Pages;

use App\Filament\Office\Resources\TripInventoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTripInventory extends CreateRecord
{
    protected static string $resource = TripInventoryResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}






