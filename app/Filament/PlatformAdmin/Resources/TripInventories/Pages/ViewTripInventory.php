<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\TripInventories\Pages;

use App\Filament\PlatformAdmin\Resources\TripInventories\TripInventoryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTripInventory extends ViewRecord
{
    protected static string $resource = TripInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}






