<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Users\Pages;

use App\Filament\PlatformAdmin\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load roles relationship
        $data['roles'] = $this->record->roles->pluck('id')->toArray();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Hash password if provided
        if (isset($data['password']) && filled($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            // Remove password from data if not filled
            unset($data['password']);
        }

        // Remove roles from data as it's handled separately
        unset($data['roles']);

        return $data;
    }

    protected function afterSave(): void
    {
        $roles = $this->form->getState()['roles'] ?? [];
        
        if (!empty($roles)) {
            $this->record->syncRoles($roles);
        } else {
            $this->record->syncRoles([]);
        }
    }
}
