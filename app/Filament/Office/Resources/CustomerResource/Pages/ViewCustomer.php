<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\CustomerResource\Pages;

use App\Filament\Office\Resources\CustomerResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCustomer extends ViewRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}






