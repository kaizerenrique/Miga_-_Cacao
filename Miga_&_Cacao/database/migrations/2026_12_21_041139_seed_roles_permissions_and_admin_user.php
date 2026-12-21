<?php

use App\Models\Permission;
use App\Models\Role;
use App\Support\AdminPermissions;
use Database\Seeders\AdminAccessSeeder;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        app(AdminAccessSeeder::class)->run();
    }

    /**
     * Reverse the migrations.
     *
     * The admin user is kept to avoid deleting a real account; only the seeded
     * roles and permissions are removed.
     */
    public function down(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::query()
            ->whereIn('name', array_keys(AdminPermissions::defaultRoles()))
            ->where('guard_name', AdminPermissions::GUARD)
            ->delete();

        Permission::query()
            ->whereIn('name', AdminPermissions::all())
            ->where('guard_name', AdminPermissions::GUARD)
            ->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
