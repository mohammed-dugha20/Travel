<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Payments;

use App\Filament\PlatformAdmin\Resources\Payments\Pages\CreatePayment;
use App\Filament\PlatformAdmin\Resources\Payments\Pages\EditPayment;
use App\Filament\PlatformAdmin\Resources\Payments\Pages\ListPayments;
use App\Filament\PlatformAdmin\Resources\Payments\Schemas\PaymentForm;
use App\Filament\PlatformAdmin\Resources\Payments\Tables\PaymentsTable;
use App\Models\Payment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $navigationLabel = null;

    protected static ?string $modelLabel = null;

    protected static ?string $pluralModelLabel = null;

    public static function getNavigationLabel(): string
    {
        return __('Payments');
    }

    public static function getModelLabel(): string
    {
        return __('Payment');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Payments');
    }

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'id';

    // protected static ?string $navigationGroup = 'Financial Management';

    public static function form(Schema $schema): Schema
    {
        return PaymentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
            'create' => CreatePayment::route('/create'),
            'edit' => EditPayment::route('/{record}/edit'),
        ];
    }
}






