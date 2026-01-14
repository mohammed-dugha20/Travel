<?php

namespace App\Filament\Office\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use BackedEnum;

class EditOfficeProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-user-circle';

    protected string $view = 'filament.office.pages.edit-office-profile';

    protected static ?string $navigationLabel = 'Profile';

    protected static ?int $navigationSort = 100;

    protected static ?string $title = 'Office Profile';

    public static function getNavigationLabel(): string
    {
        return __('Profile');
    }

    public function getTitle(): string
    {
        return __('Office Profile');
    }

    public ?array $data = [];

    public function mount(): void
    {
        $user = auth()->user();

        if (!$user) {
            return;
        }

        $office = $user->office;

        $this->form->fill([
            // Office data
            'office_name' => $office?->name,
            'office_address' => $office?->address,
            'office_description' => $office?->description,
            'established_at' => $office?->established_at,
            'logo_path' => $office?->logo_path,
            'cover_image_path' => $office?->cover_image_path,
            'status' => $office?->status,

            // User data
            'user_name' => $user->name,
            'user_email' => $user->email,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(__('Office Information'))
                    ->schema([
                        TextInput::make('office_name')
                            ->label(__('Office Name'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        FileUpload::make('logo_path')
                            ->label(__('Office Logo'))
                            ->image()
                            ->disk('public')
                            ->directory('office-logos')
                            ->maxSize(2048)
                            ->columnSpan(1),

                        FileUpload::make('cover_image_path')
                            ->label(__('Cover Image'))
                            ->image()
                            ->disk('public')
                            ->directory('office-covers')
                            ->maxSize(5120)
                            ->columnSpan(1),

                        Textarea::make('office_address')
                            ->label(__('Address'))
                            ->rows(3)
                            ->columnSpanFull(),

                        Textarea::make('office_description')
                            ->label(__('Description'))
                            ->rows(4)
                            ->columnSpanFull(),

                        DatePicker::make('established_at')
                            ->label(__('Established Date'))
                            ->columnSpan(1),

                        TextInput::make('status')
                            ->label(__('Status'))
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Section::make(__('Account Information'))
                    ->schema([
                        TextInput::make('user_name')
                            ->label(__('Full Name'))
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('user_email')
                            ->label(__('Email Address'))
                            ->email()
                            ->required()
                            //->unique('users', 'email', ignoreRecord: true)
                            ->columnSpan(1),

                        TextInput::make('current_password')
                            ->label(__('Current Password'))
                            ->password()
                            ->revealable()
                            ->dehydrated(false)
                            ->columnSpan(1),

                        TextInput::make('new_password')
                            ->label(__('New Password'))
                            ->password()
                            ->revealable()
                            ->dehydrated(false)
                            ->columnSpan(1),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $user = auth()->user();
        $office = $user->office;

        // Verify current password
        if (filled($data['new_password'] ?? null)) {
            if (!isset($data['current_password']) || !Hash::check($data['current_password'], $user->password)) {
                Notification::make()
                    ->title(__('Current password is incorrect'))
                    ->danger()
                    ->send();
                return;
            }
        }

        try {
            $office->update([
                'name' => $data['office_name'],
                'address' => $data['office_address'] ?? null,
                'description' => $data['office_description'] ?? null,
                'established_at' => $data['established_at'] ?? null,
                'logo_path' => $data['logo_path'] ?? null,
                'cover_image_path' => $data['cover_image_path'] ?? null,
            ]);

            $userData = [
                'name' => $data['user_name'],
                'email' => $data['user_email'],
            ];

            if (filled($data['new_password'] ?? null)) {
                $userData['password'] = Hash::make($data['new_password']);
            }

            $user->update($userData);

            Notification::make()
                ->title(__('Profile updated successfully'))
                ->success()
                ->send();

        } catch (\Exception $e) {
            Notification::make()
                ->title(__('Failed to update profile'))
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
