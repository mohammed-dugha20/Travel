<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Office;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class OfficeManagerUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or get the office_manager role
        $officeManagerRole = Role::firstOrCreate([
            'name' => 'office_manager',
            'guard_name' => 'web'
        ]);

        // Create a test office if none exists
        $office = Office::first();
        
        if (!$office) {
            // Create a user for the office first
            $officeOwner = User::firstOrCreate(
                ['email' => 'office.owner@example.com'],
                [
                    'name' => 'Office Owner',
                    'password' => Hash::make('password'),
                    'status' => true,
                ]
            );

            // Create an office
            $office = Office::create([
                'user_id' => $officeOwner->id,
                'name' => 'Main Travel Office',
                'address' => '123 Main Street, City, Country',
                'status' => 'approved',
                'description' => 'Main travel office for testing',
                'established_at' => now()->subYears(2),
            ]);

            $this->command->info("Created office: {$office->name}");
        }

        // Create or update the office manager user
        $officeManager = User::firstOrCreate(
            ['email' => 'manager@office.com'],
            [
                'name' => 'Office Manager',
                'password' => Hash::make('password'),
                'status' => true,
            ]
        );

        // Assign role
        if (!$officeManager->hasRole('office_manager')) {
            $officeManager->assignRole($officeManagerRole);
        }

        // Check if user already has an office
        if (!$officeManager->office) {
            // Check if the selected office already has a different user assigned
            if ($office->user_id && $office->user_id !== $officeManager->id) {
                // Create a new office for this manager
                $office = Office::create([
                    'user_id' => $officeManager->id,
                    'name' => 'Office Manager Branch',
                    'address' => '456 Manager Street, City, Country',
                    'status' => 'approved',
                    'description' => 'Office manager test branch',
                    'established_at' => now()->subYear(),
                ]);
                $this->command->info("Created new office for manager: {$office->name}");
            } else {
                // Associate the manager with the existing office
                $office->update(['user_id' => $officeManager->id]);
                $this->command->info("Associated manager with office: {$office->name}");
            }
        } else {
            $this->command->info("Manager already has office: {$officeManager->office->name}");
        }

        $this->command->info('Office Manager User created/updated successfully!');
        $this->command->info('');
        $this->command->info('=== Office Manager Login Credentials ===');
        $this->command->info('Email: manager@office.com');
        $this->command->info('Password: password');
        $this->command->info('Panel URL: /office');
        $this->command->info('========================================');
        $this->command->info('');
    }
}

