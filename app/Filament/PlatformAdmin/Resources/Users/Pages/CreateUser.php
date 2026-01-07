<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Users\Pages;

use App\Filament\PlatformAdmin\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Remove roles from data as it's handled separately
        unset($data['roles']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $roles = $this->form->getState()['roles'] ?? [];
        
        if (!empty($roles)) {
            $this->record->syncRoles($roles);
        }
    }
}
