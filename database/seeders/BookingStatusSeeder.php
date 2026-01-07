<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BookingStatus;
use Illuminate\Database\Seeder;

class BookingStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            'Pending Payment',
            'Partially Paid',
            'Confirmed',
            'Cancelled',
            'Rejected',
            'Paid',
        ];

        foreach ($statuses as $status) {
            BookingStatus::firstOrCreate([
                'name' => $status,
            ]);
        }

        $this->command->info('Booking statuses seeded successfully!');
        $this->command->info('Total Booking Statuses: ' . BookingStatus::count());
    }
}

