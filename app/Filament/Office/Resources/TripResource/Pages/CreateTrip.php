<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources\TripResource\Pages;

use App\Filament\Office\Resources\TripResource;
use App\Models\TripInventory;
use App\Models\TripPrice;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateTrip extends CreateRecord
{
    protected static string $resource = TripResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Automatically assign the authenticated user's office ID
        $data['office_id'] = auth()->user()->office?->id;

        return $data;
    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        return DB::transaction(function () use ($data) {
            // Extract inventory and prices data before creating trip
            $inventoryData = [
                'start_date' => $data['start_date'] ?? null,
                'end_date' => $data['end_date'] ?? null,
                'status' => $data['inventory_status'] ?? 'draft',
                'total_seats' => $data['total_seats'] ?? null,
                'available_seats' => $data['available_seats'] ?? null,
                
            ];

            $pricesData = $data['prices'] ?? [];

            // Remove nested data from trip data
            unset(
                $data['start_date'],
                $data['end_date'],
                $data['inventory_status'],
                $data['total_seats'],
                $data['available_seats'],
                $data['prices']
            );

            // Create Trip
            $trip = parent::handleRecordCreation($data);

            // Create TripInventory if inventory data is provided
            if (!empty($inventoryData['start_date']) && !empty($inventoryData['end_date'])) {
                $tripInventory = TripInventory::create([
                    'trip_id' => $trip->id,
                    'start_date' => $inventoryData['start_date'],
                    'end_date' => $inventoryData['end_date'],
                    'total_seats' => $inventoryData['total_seats'],
                    'available_seats' => $inventoryData['available_seats'],
                    'status' => $inventoryData['status'],
                ]);

                // Create TripPrice records if prices data is provided
                if (!empty($pricesData) && is_array($pricesData)) {
                    foreach ($pricesData as $priceData) {
                        if (isset($priceData['type']) && isset($priceData['price'])) {
                            TripPrice::create([
                                'trip_inventory_id' => $tripInventory->id,
                                'type' => $priceData['type'],
                                'price' => $priceData['price'],
                            ]);
                        }
                    }
                }
            }

            return $trip;
        });
    }
}




