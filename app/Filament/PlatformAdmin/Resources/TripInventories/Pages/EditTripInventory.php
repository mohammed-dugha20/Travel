<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\TripInventories\Pages;

use App\Filament\PlatformAdmin\Resources\TripInventories\TripInventoryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTripInventory extends EditRecord
{
    protected static string $resource = TripInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}

