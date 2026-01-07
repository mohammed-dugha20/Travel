<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\PaymentResource\Pages;

use App\Filament\Office\Resources\PaymentResource;
use Filament\Resources\Pages\ListRecords;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}






