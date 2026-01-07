<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\TripResource\Pages;

use App\Filament\Office\Resources\TripResource;
use Filament\Resources\Pages\ViewRecord;

class ViewTrip extends ViewRecord
{
    protected static string $resource = TripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}




