<?php

namespace App\Filament\PlatformAdmin\Resources\LandingPageSettings\Pages;

use App\Filament\PlatformAdmin\Resources\LandingPageSettings\LandingPageSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLandingPageSettings extends ListRecords
{
    protected static string $resource = LandingPageSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
