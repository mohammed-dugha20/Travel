<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Offices\Tables;

use App\Models\Office;
use Filament\Actions\Action;

use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;

use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class OfficesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo_path')
                    ->label(__('Logo'))
                    ->circular()
                    ->defaultImageUrl(url('/images/default-office.png'))
                    ->size(50),

                TextColumn::make('name')
                    ->label(__('Agency Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-building-office'),

                TextColumn::make('user.name')
                    ->label(__('Owner'))
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user'),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        'suspended' => 'gray',
                        default => 'info',
                    })
                    ->formatStateUsing(fn(string $state): string => ucfirst($state))
                    ->sortable(),

                TextColumn::make('address')
                    ->label(__('Address'))
                    ->searchable()
                    ->limit(30)
                    ->icon('heroicon-o-map-pin')
                    ->toggleable(),

                TextColumn::make('established_at')
                    ->label(__('Established Date'))
                    ->date()
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('trips_count')
                    ->label(__('Trips'))
                    ->counts('trips')
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-o-map')
                    ->sortable(),

                TextColumn::make('bookings_count')
                    ->label(__('Bookings'))
                    ->counts('bookings')
                    ->badge()
                    ->color('success')
                    ->icon('heroicon-o-ticket')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('Created'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(__('Updated'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('Status'))
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'suspended' => 'Suspended',
                    ])
                    ->multiple(),

                SelectFilter::make('user_id')
                    ->label(__('Owner'))
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),

                // Quick Status Change Actions
                Action::make('approve')
                    ->label(__('Approve'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn(Office $record): bool => $record->status !== 'approved')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Office')
                    ->modalDescription(fn(Office $record): string => "Are you sure you want to approve '{$record->name}'?")
                    ->modalSubmitActionLabel('Yes, Approve')
                    ->action(function (Office $record): void {
                        $record->update(['status' => 'approved']);

                        Notification::make()
                            ->success()
                            ->title('Office Approved')
                            ->body("'{$record->name}' has been approved successfully.")
                            ->send();
                    }),

                Action::make('reject')
                    ->label(__('Reject'))
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn(Office $record): bool => $record->status !== 'rejected')
                    ->requiresConfirmation()
                    ->modalHeading('Reject Office')
                    ->modalDescription(fn(Office $record): string => "Are you sure you want to reject '{$record->name}'? This will prevent them from accessing the system.")
                    ->modalSubmitActionLabel('Yes, Reject')
                    ->action(function (Office $record): void {
                        $record->update(['status' => 'rejected']);

                        Notification::make()
                            ->danger()
                            ->title('Office Rejected')
                            ->body("'{$record->name}' has been rejected.")
                            ->send();
                    }),

                Action::make('suspend')
                    ->label(__('Suspend'))
                    ->icon('heroicon-o-pause-circle')
                    ->color('warning')
                    ->visible(fn(Office $record): bool => $record->status !== 'suspended')
                    ->requiresConfirmation()
                    ->modalHeading('Suspend Office')
                    ->modalDescription(fn(Office $record): string => "Are you sure you want to suspend '{$record->name}'? This will temporarily restrict their access.")
                    ->modalSubmitActionLabel('Yes, Suspend')
                    ->action(function (Office $record): void {
                        $record->update(['status' => 'suspended']);

                        Notification::make()
                            ->warning()
                            ->title('Office Suspended')
                            ->body("'{$record->name}' has been suspended.")
                            ->send();
                    }),

                Action::make('set_pending')
                    ->label(__('Set to Pending'))
                    ->icon('heroicon-o-clock')
                    ->color('gray')
                    ->visible(fn(Office $record): bool => $record->status !== 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Set Office to Pending')
                    ->modalDescription(fn(Office $record): string => "Are you sure you want to set '{$record->name}' to pending status?")
                    ->modalSubmitActionLabel('Yes, Set to Pending')
                    ->action(function (Office $record): void {
                        $record->update(['status' => 'pending']);

                        Notification::make()
                            ->info()
                            ->title('Office Set to Pending')
                            ->body("'{$record->name}' has been set to pending status.")
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Bulk Status Change Actions
                    BulkAction::make('bulk_approve')
                        ->label(__('Approve Selected'))
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Approve Selected Offices')
                        ->modalDescription('Are you sure you want to approve the selected offices?')
                        ->modalSubmitActionLabel('Yes, Approve All')
                        ->action(function (Collection $records): void {
                            $count = $records->count();
                            $records->each->update(['status' => 'approved']);

                            Notification::make()
                                ->success()
                                ->title('Offices Approved')
                                ->body("{$count} office(s) have been approved successfully.")
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('bulk_reject')
                        ->label(__('Reject Selected'))
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Reject Selected Offices')
                        ->modalDescription('Are you sure you want to reject the selected offices? This will prevent them from accessing the system.')
                        ->modalSubmitActionLabel('Yes, Reject All')
                        ->action(function (Collection $records): void {
                            $count = $records->count();
                            $records->each->update(['status' => 'rejected']);

                            Notification::make()
                                ->danger()
                                ->title('Offices Rejected')
                                ->body("{$count} office(s) have been rejected.")
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('bulk_suspend')
                        ->label(__('Suspend Selected'))
                        ->icon('heroicon-o-pause-circle')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalHeading('Suspend Selected Offices')
                        ->modalDescription('Are you sure you want to suspend the selected offices? This will temporarily restrict their access.')
                        ->modalSubmitActionLabel('Yes, Suspend All')
                        ->action(function (Collection $records): void {
                            $count = $records->count();
                            $records->each->update(['status' => 'suspended']);

                            Notification::make()
                                ->warning()
                                ->title('Offices Suspended')
                                ->body("{$count} office(s) have been suspended.")
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('bulk_set_pending')
                        ->label(__('Set to Pending'))
                        ->icon('heroicon-o-clock')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->modalHeading('Set Selected Offices to Pending')
                        ->modalDescription('Are you sure you want to set the selected offices to pending status?')
                        ->modalSubmitActionLabel('Yes, Set All to Pending')
                        ->action(function (Collection $records): void {
                            $count = $records->count();
                            $records->each->update(['status' => 'pending']);

                            Notification::make()
                                ->info()
                                ->title('Offices Set to Pending')
                                ->body("{$count} office(s) have been set to pending status.")
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}






