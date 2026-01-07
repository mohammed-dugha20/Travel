<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\TripInventories\Pages;

use App\Filament\PlatformAdmin\Resources\TripInventories\TripInventoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTripInventories extends ListRecords
{
    protected static string $resource = TripInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}






