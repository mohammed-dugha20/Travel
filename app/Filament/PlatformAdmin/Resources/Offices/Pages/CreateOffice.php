<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Offices\Pages;

use App\Filament\PlatformAdmin\Resources\Offices\OfficeResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateOffice extends CreateRecord
{
    protected static string $resource = OfficeResource::class;

    /**
     * قبل إنشاء السجل في جدول المكاتب، ننشئ حساب User خاص بالمكتب
     * باستخدام الحقول المضافة في الفورم، ثم نربط المكتب به عبر user_id.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userData = [
            'name' => $data['user_name'] ?? null,
            'email' => $data['user_email'] ?? null,
            'password' => $data['user_password'] ?? null,
            'status' => $data['user_status'] ?? true,
        ];

        // تشفير كلمة المرور
        if (! empty($userData['password'])) {
            $userData['password'] = Hash::make($userData['password']);
        }

        /** @var \App\Models\User $user */
        $user = User::create($userData);

        // إعطاء دور office_manager بشكل افتراضي
        $officeManagerRole = Role::where('name', 'office_manager')->first();
        if ($officeManagerRole) {
            $user->assignRole($officeManagerRole);
        }

        // ربط المكتب بالمستخدم الذي تم إنشاؤه
        $data['user_id'] = $user->id;

        // إزالة الحقول الوهمية حتى لا يحاول Laravel حفظها في جدول offices
        unset(
            $data['user_name'],
            $data['user_email'],
            $data['user_password'],
            $data['user_status'],
        );

        return $data;
    }
}





