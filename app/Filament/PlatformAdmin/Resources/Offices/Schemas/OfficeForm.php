<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Offices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class OfficeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make(__('Basic Information'))
                    ->schema([
                        TextInput::make('user_name')
                            ->label(__('Owner'))
                            ->required()
                            ->maxLength(255)
                            ->helperText('Full name for the office account owner.')
                            ->columnSpan(1),

                        TextInput::make('user_email')
                            ->label(__('Email Address'))
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique('users', 'email')
                            ->helperText('Email used to log in to the office account.')
                            ->columnSpan(1),

                        TextInput::make('user_password')
                            ->label(__('Password'))
                            ->password()
                            ->required()
                            ->minLength(8)
                            ->revealable()
                            ->helperText('Minimum 8 characters for the office account.')
                            ->columnSpan(1),


                        Toggle::make('user_status')
                            ->label(__('Active Status'))
                            ->default(true)
                            ->helperText('Enable or disable the office user account access.')
                            ->columnSpan(1),

                        TextInput::make('name')
                            ->label(__('Agency Name'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(1),

                        Select::make('status')
                            ->label(__('Status'))
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'suspended' => 'Suspended',
                            ])
                            ->default('pending')
                            ->required()
                            ->columnSpan(1),

                        DatePicker::make('established_at')
                            ->label(__('Established Date'))
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make(__('Contact & Location'))
                    ->schema([
                        TextInput::make('address')
                            ->label(__('Address'))
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label(__('Description'))
                            ->rows(4)
                            ->maxLength(65535)
                            ->columnSpanFull(),

                        Repeater::make('contacts')
                            ->relationship()
                            ->label(__('Office Contacts'))
                            ->schema([
                                Select::make('type')
                                    ->label(__('Contact Type'))
                                    ->options([
                                        'phone' => 'Phone',
                                        'mobile' => 'Mobile',
                                        'fax' => 'Fax',
                                        'email' => 'Email',
                                        'website' => 'Website',
                                        'whatsapp' => 'WhatsApp',
                                        'telegram' => 'Telegram',
                                        'facebook' => 'Facebook',
                                        'instagram' => 'Instagram',
                                        'twitter' => 'Twitter',
                                        'linkedin' => 'LinkedIn',
                                        'other' => 'Other',
                                    ])
                                    ->required()
                                    ->searchable()
                                    ->native(false)
                                    ->columnSpan(1),

                                TextInput::make('label')
                                    ->label(__('Label'))
                                    ->placeholder('e.g., Main Office, Support, Sales')
                                    ->maxLength(255)
                                    ->columnSpan(1),

                                TextInput::make('value')
                                    ->label(__('Contact Value'))
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter contact information')
                                    ->columnSpan(1),

                                Toggle::make('is_primary')
                                    ->label(__('Primary Contact'))
                                    ->helperText(__('Mark as primary contact for this type.'))
                                    ->default(false)
                                    ->inline(false)
                                    ->columnSpan(1),
                            ])
                            ->columns(4)
                            ->defaultItems(0)
                            ->addActionLabel(__('Add Contact'))
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->itemLabel(
                                fn(array $state): ?string =>
                                ($state['type'] ?? 'Contact') .
                                ($state['label'] ? ' - ' . $state['label'] : '') .
                                ($state['value'] ? ': ' . $state['value'] : '')
                            )
                            ->columnSpanFull(),
                    ]),

                \Filament\Schemas\Components\Section::make(__('Media'))
                    ->schema([
                        FileUpload::make('logo_path')
                            ->label(__('Logo'))
                            ->image()
                            ->disk('public')
                            ->directory('offices/logos')
                            ->visibility('public')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                                '4:3',
                            ])
                            ->maxSize(2048)
                            ->columnSpan(1),

                        FileUpload::make('cover_image_path')
                            ->label(__('Cover Image'))
                            ->image()
                            ->disk('public')
                            ->directory('offices/covers')
                            ->visibility('public')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '21:9',
                            ])
                            ->maxSize(4096)
                            ->columnSpan(1),

                        FileUpload::make('wallet_qr_code_path')
                            ->label(__('Wallet QR Code'))
                            ->image()
                            ->disk('public')
                            ->directory('offices/qr-codes')
                            ->visibility('public')
                            ->maxSize(1024)
                            ->helperText('QR code for wallet payments.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}

