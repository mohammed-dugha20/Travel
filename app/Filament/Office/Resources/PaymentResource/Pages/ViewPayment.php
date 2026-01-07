<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\PaymentResource\Pages;

use App\Filament\Office\Resources\PaymentResource;
use Filament\Resources\Pages\ViewRecord;

class ViewPayment extends ViewRecord
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}






