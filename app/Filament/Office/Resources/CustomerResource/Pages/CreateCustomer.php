<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\CustomerResource\Pages;

use App\Filament\Office\Resources\CustomerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}






