<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (config('admin_permissions') as $permissions) {
            foreach (array_keys($permissions) as $permission) {
                Permission::firstOrCreate(['name' => $permission]);
            }
        }

        Permission::firstOrCreate(['name' => 'manage tenants']);

        // assign permission to user
        Role::findByName('admin')->givePermissionTo([
            'manage tenants',
        ]);
    }
}
