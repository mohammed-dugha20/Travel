<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeatQualitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seatQualities = [
            [
                'name' => 'standard',
                'display_name' => 'Standard',
                'percentage_multiplier' => 100.00,
                'description' => 'Standard seat with no additional markup',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'premium',
                'display_name' => 'Premium',
                'percentage_multiplier' => 120.00,
                'description' => 'Premium seat with 20% markup',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'vip',
                'display_name' => 'VIP',
                'percentage_multiplier' => 150.00,
                'description' => 'VIP seat with 50% markup',
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('seat_qualities')->insert($seatQualities);
    }
}
