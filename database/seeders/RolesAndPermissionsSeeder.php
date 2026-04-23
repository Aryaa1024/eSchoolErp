<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $modules = config('acl.modules', []);
        $roles = config('acl.roles', []);
        $guardName = config('auth.defaults.guard', 'web');
        $allPermissions = [];

        foreach ($modules as $module => $permissions) {
            foreach ($permissions as $permission) {
                $permissionName = "{$module}.{$permission}";
                $allPermissions[] = $permissionName;

                Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => $guardName,
                ]);
            }
        }

        foreach ($roles as $roleName => $permissions) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => $guardName,
            ]);

            $role->syncPermissions($permissions === ['*'] ? $allPermissions : $permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
