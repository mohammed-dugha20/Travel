<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            // User Management
            'view users',
            'create users',
            'edit users',
            'delete users',
            'manage users',

            // Office Management
            'view offices',
            'create offices',
            'edit offices',
            'delete offices',
            'manage offices',
            'approve offices',

            // Trip Management
            'view trips',
            'create trips',
            'edit trips',
            'delete trips',
            'manage trips',

            // Booking Management
            'view bookings',
            'create bookings',
            'edit bookings',
            'delete bookings',
            'manage bookings',
            'cancel bookings',

            // Customer Management
            'view customers',
            'create customers',
            'edit customers',
            'delete customers',
            'manage customers',

            // Invoice Management
            'view invoices',
            'create invoices',
            'edit invoices',
            'delete invoices',
            'manage invoices',
            'send invoices',

            // Payment Management
            'view payments',
            'create payments',
            'edit payments',
            'delete payments',
            'manage payments',
            'process payments',

            // Commission Management
            'view commissions',
            'create commissions',
            'edit commissions',
            'delete commissions',
            'manage commissions',

            // Financial Reports
            'view financial reports',
            'export financial reports',
            'view analytics',

            // Platform Administration
            'access platform admin',
            'manage system settings',
            'manage roles and permissions',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web']
            );
        }

        // Create Roles
        $roles = [
            'platform_admin' => [
                'description' => 'Platform Administrator - Full system access',
                'permissions' => Permission::all()->pluck('name')->toArray(),
            ],
            'admin' => [
                'description' => 'Administrator - Manage all operations',
                'permissions' => [
                    'view users',
                    'create users',
                    'edit users',
                    'delete users',
                    'view offices',
                    'create offices',
                    'edit offices',
                    'delete offices',
                    'approve offices',
                    'view trips',
                    'create trips',
                    'edit trips',
                    'delete trips',
                    'view bookings',
                    'create bookings',
                    'edit bookings',
                    'delete bookings',
                    'cancel bookings',
                    'view customers',
                    'create customers',
                    'edit customers',
                    'delete customers',
                    'view invoices',
                    'create invoices',
                    'edit invoices',
                    'delete invoices',
                    'send invoices',
                    'view payments',
                    'create payments',
                    'edit payments',
                    'delete payments',
                    'process payments',
                    'view commissions',
                    'create commissions',
                    'edit commissions',
                    'view financial reports',
                    'export financial reports',
                    'view analytics',
                ],
            ],
            'office_manager' => [
                'description' => 'Office Manager - Manage office operations',
                'permissions' => [
                    'view users',
                    'create users',
                    'edit users',
                    'view offices',
                    'edit offices',
                    'view trips',
                    'create trips',
                    'edit trips',
                    'view bookings',
                    'create bookings',
                    'edit bookings',
                    'cancel bookings',
                    'view customers',
                    'create customers',
                    'edit customers',
                    'view invoices',
                    'create invoices',
                    'edit invoices',
                    'send invoices',
                    'view payments',
                    'create payments',
                    'view commissions',
                    'view financial reports',
                    'view analytics',
                ],
            ],
        ];
        foreach ($roles as $roleName => $roleData) {
            $role = Role::firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web']
            );

            // Assign permissions to role
            $role->syncPermissions($roleData['permissions']);

            $this->command->info("Created role: {$roleName} with " . count($roleData['permissions']) . ' permissions');
        }

        $this->command->info('Roles and Permissions seeded successfully!');
        $this->command->info('Total Permissions: ' . Permission::count());
        $this->command->info('Total Roles: ' . Role::count());
    }
}
