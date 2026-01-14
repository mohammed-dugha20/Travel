<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\MyBookingResource\Pages;

use App\Filament\Office\Resources\MyBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMyBookings extends ListRecords
{
    protected static string $resource = MyBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
