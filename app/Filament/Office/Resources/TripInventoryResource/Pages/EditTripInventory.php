<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\TripInventoryResource\Pages;

use App\Filament\Office\Resources\TripInventoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTripInventory extends EditRecord
{
    protected static string $resource = TripInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}




