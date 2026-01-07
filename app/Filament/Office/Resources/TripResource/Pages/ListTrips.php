<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\TripResource\Pages;

use App\Filament\Office\Pages\CreateCompleteTrip;
use App\Filament\Office\Resources\TripResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrips extends ListRecords
{
    protected static string $resource = TripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createCompleteTrip')
                ->label('Create Complete Trip')
                ->icon('heroicon-o-sparkles')
                ->color('success')
                ->url(CreateCompleteTrip::getUrl()),
            CreateAction::make(),
        ];
    }
}

