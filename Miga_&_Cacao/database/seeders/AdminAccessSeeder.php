<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class AdminAccessSeeder extends Seeder
{
    /**
     * Seed the base permissions, roles and first administrator account.
     *
     * This seeder is idempotent and can be safely executed on every deployment.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (AdminPermissions::all() as $permissionName) {
            Permission::findOrCreate($permissionName, AdminPermissions::GUARD);
        }

        foreach (AdminPermissions::defaultRoles() as $roleName => $permissionNames) {
            $role = Role::findOrCreate($roleName, AdminPermissions::GUARD);

            if ($permissionNames !== []) {
                $role->givePermissionTo($permissionNames);
            }
        }

        $admin = User::query()->firstOrCreate(
            ['email' => config('admin.user.email')],
            [
                'name' => config('admin.user.name'),
                'password' => config('admin.user.password'),
            ],
        );

        if (! $admin->email_verified_at) {
            $admin->forceFill(['email_verified_at' => now()])->save();
        }

        if (! $admin->hasRole(AdminPermissions::ROLE_ADMIN)) {
            $admin->assignRole(AdminPermissions::ROLE_ADMIN);
        }

        $adminRole = Role::findByName(AdminPermissions::ROLE_ADMIN, AdminPermissions::GUARD);

        if (! $adminRole->hasAllPermissions(AdminPermissions::all())) {
            $adminRole->givePermissionTo(AdminPermissions::all());
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
