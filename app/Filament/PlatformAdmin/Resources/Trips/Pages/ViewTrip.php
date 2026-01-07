<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Trips\Pages;

use App\Filament\PlatformAdmin\Resources\Trips\TripResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTrip extends ViewRecord
{
    protected static string $resource = TripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}






