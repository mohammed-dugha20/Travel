<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'booking_office_commission_rate',
                'value' => '0.10',
                'type' => 'number',
                'group' => 'commission',
                'description' => 'Commission rate for the office that creates the booking (e.g., 0.10 = 10%)',
            ],
            [
                'key' => 'platform_admin_commission_rate',
                'value' => '0.05',
                'type' => 'number',
                'group' => 'commission',
                'description' => 'Commission rate for the platform administrator (e.g., 0.05 = 5%)',
            ],
            [
                'key' => 'commission_rate',
                'value' => '0.10',
                'type' => 'number',
                'group' => 'commission',
                'description' => 'Default commission rate for office bookings (e.g., 0.10 = 10%)',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
