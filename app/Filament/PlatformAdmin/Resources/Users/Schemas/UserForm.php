<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Users\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('Full Name'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('email')
                    ->label(__('Email Address'))
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('password')
                    ->label(__('Password'))
                    ->password()
                    ->required(fn(string $operation): bool => $operation === 'create')
                    ->dehydrated(fn($state): bool => filled($state))
                    ->minLength(8)
                    ->helperText(__('Leave blank to keep current password when editing.'))
                    ->columnSpanFull(),



                FileUpload::make('image_url')
                    ->label(__('Profile Image'))
                    ->image()
                    ->disk('public')
                    ->directory('users/profile-images')
                    ->visibility('public')
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        null,
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->maxSize(2048)
                    ->columnSpan(1),

                Select::make('roles')
                    ->label(__('Roles'))
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->required()
                    ->helperText(__('Select one or more roles for this user.'))
                    ->columnSpanFull(),

                Toggle::make('status')
                    ->label(__('Active Status'))
                    ->helperText(__('Enable or disable user account access.'))
                    ->default(true)
                    ->columnSpanFull(),
            ]);
    }
}
