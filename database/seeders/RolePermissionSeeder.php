<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus cache permission
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ==========================
        // PERMISSIONS
        // ==========================

        $permissions = [
            'view-dashboard',

            'view-users',
            'edit-users',
            'delete-users',

            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // ==========================
        // ROLES
        // ==========================

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $manager = Role::firstOrCreate([
            'name' => 'manager',
            'guard_name' => 'web',
        ]);

        // ==========================
        // BERIKAN SEMUA PERMISSION KE ADMIN
        // ==========================

        $admin->syncPermissions($permissions);

        // ==========================
        // PERMISSION MANAGER
        // ==========================

        $manager->syncPermissions([
            'view-dashboard',
            'view-users',
        ]);
    }
}
