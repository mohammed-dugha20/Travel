<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreatePlatformAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure roles are seeded first
        $this->command->info('Creating Platform Admin User...');

        $platformAdminRole = Role::where('name', 'platform_admin')->first();

        if (! $platformAdminRole) {
            $this->command->error('platform_admin role not found. Please run RolesAndPermissionsSeeder first.');
            
            return;
        }

        // Create or update platform admin user
        $admin = User::updateOrCreate(
            [
                'email' => 'admin@platform.com',
            ],
            [
                'name' => 'Platform Administrator',
                'email' => 'admin@platform.com',
                'password' => Hash::make('password'), // Change this in production!
                'image_url' => 'https://via.placeholder.com/150',
                'status' => true,
                'email_verified_at' => now(),
            ]
        );

        // Assign platform_admin role
        if (! $admin->hasRole('platform_admin')) {
            $admin->assignRole('platform_admin');
            $this->command->info('Assigned platform_admin role to user.');
        }

        $this->command->info('Platform Admin User created successfully!');
        $this->command->warn('Email: admin@platform.com');
        $this->command->warn('Password: password (Please change this in production!)');
    }
}
