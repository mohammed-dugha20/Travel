<?php

namespace App\Filament\PlatformAdmin\Pages;

use App\Models\Setting;
use BackedEnum;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected string $view = 'filament.platform-admin.pages.manage-settings';

    protected static ?string $navigationLabel = null;

    protected static ?string $title = null;

    public static function getNavigationLabel(): string
    {
        return __('Settings');
    }

    public function getTitle(): string
    {
        return __('System Settings');
    }

    protected static ?int $navigationSort = 100;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'booking_office_commission_rate' => Setting::get('booking_office_commission_rate', 0.10),
            'platform_admin_commission_rate' => Setting::get('platform_admin_commission_rate', 0.05),
            'commission_rate' => Setting::get('commission_rate', 0.10),
            'wallet_qr_code' => Setting::get('wallet_qr_code'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(__('Payment Settings'))
                    ->description(__('Configure payment options for the platform'))
                    ->schema([
                        FileUpload::make('wallet_qr_code')
                            ->label(__('Wallet QR Code'))
                            ->helperText(__('Upload a QR code image for your payment wallet. Users will scan this to pay for trips.'))
                            ->image()
                            ->disk('public')
                            ->directory('wallet-qr-codes')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg'])
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                            ])
                            ->downloadable()
                            ->openable()
                            ->nullable(),
                    ])
                    ->columns(1),

                Section::make(__('Commission Rates'))
                    ->description(__('Configure commission rates for bookings. Values should be decimal (e.g., 0.10 for 10%)'))
                    ->schema([
                        TextInput::make('booking_office_commission_rate')
                            ->label(__('Booking Office Commission Rate'))
                            ->helperText(__('Commission rate for the office that creates the booking (e.g., 0.10 = 10%)'))
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(1)
                            ->required()
                            ->suffix('%')
                            ->formatStateUsing(fn($state) => $state * 100)
                            ->dehydrateStateUsing(fn($state) => $state / 100),

                        TextInput::make('platform_admin_commission_rate')
                            ->label(__('Platform Admin Commission Rate'))
                            ->helperText(__('Commission rate for the platform administrator (e.g., 0.05 = 5%)'))
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(1)
                            ->required()
                            ->suffix('%')
                            ->formatStateUsing(fn($state) => $state * 100)
                            ->dehydrateStateUsing(fn($state) => $state / 100),

                        TextInput::make('commission_rate')
                            ->label(__('Default Commission Rate'))
                            ->helperText(__('Default commission rate for office bookings (e.g., 0.10 = 10%)'))
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(1)
                            ->required()
                            ->suffix('%')
                            ->formatStateUsing(fn($state) => $state * 100)
                            ->dehydrateStateUsing(fn($state) => $state / 100),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Save wallet QR code if provided
        if (isset($data['wallet_qr_code'])) {
            Setting::set('wallet_qr_code', $data['wallet_qr_code'], 'string', 'payment', 'QR code image for payment wallet');
        }

        Setting::set('booking_office_commission_rate', $data['booking_office_commission_rate'], 'number', 'commission', 'Commission rate for the office that creates the booking');
        Setting::set('platform_admin_commission_rate', $data['platform_admin_commission_rate'], 'number', 'commission', 'Commission rate for the platform administrator');
        Setting::set('commission_rate', $data['commission_rate'], 'number', 'commission', 'Default commission rate for office bookings');

        Notification::make()
            ->success()
            ->title(__('Settings saved'))
            ->body(__('Settings have been updated successfully.'))
            ->send();
    }
}
