<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LandingPageSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\LandingPageSetting::create([
            'hero_title' => 'Navigate Corporate Travel Like a Captain.',
            'hero_subtitle' => 'Streamline bookings, automate payments, and gain powerful insights. The all-in-one platform designed for modern travel agencies and corporate clients.',
            'hero_cta_text' => 'Start Free Trial',
            'hero_cta_url' => '#',
            'features' => [
                [
                    'title' => 'Unified Payments',
                    'description' => 'Handle deposits, full payments, and automated invoicing in one secure system.',
                    'icon' => 'card',
                ],
                [
                    'title' => 'One-Click Booking',
                    'description' => 'Instantly generate itineraries and manage reservations without switching tabs.',
                    'icon' => 'cursor-click',
                ],
                [
                    'title' => 'Real-time Analytics',
                    'description' => 'Track performance with detailed dashboards for both agencies and corporate partners.',
                    'icon' => 'chart-bar',
                ],
            ],
            'stats' => [
                ['value' => '500+', 'label' => 'Agencies Onboarded'],
                ['value' => '10k+', 'label' => 'Trips Managed'],
                ['value' => '$50M+', 'label' => 'Transactions Processed'],
                ['value' => '99.9%', 'label' => 'Uptime Guarantee'],
            ],
        ]);
    }
}
