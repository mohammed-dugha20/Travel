<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Trips\Pages;

use App\Filament\PlatformAdmin\Resources\Trips\TripResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrips extends ListRecords
{
    protected static string $resource = TripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}






