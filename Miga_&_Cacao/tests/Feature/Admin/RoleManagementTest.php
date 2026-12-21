<?php

namespace Tests\Feature\Admin;

use App\Models\Role;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();
    }

    public function test_seeded_admin_user_can_access_admin_sections(): void
    {
        $admin = $this->admin();

        $this->assertTrue($admin->hasRole(AdminPermissions::ROLE_ADMIN));
        $this->assertTrue($admin->can(AdminPermissions::ROLES_VIEW));

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.roles.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.permissions.index'))->assertOk();
    }

    public function test_admin_can_create_a_role_with_permissions(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.roles.store'), [
            'name' => 'Repostero',
            'permissions' => [
                AdminPermissions::DASHBOARD_VIEW,
                AdminPermissions::ROLES_VIEW,
            ],
        ]);

        $response->assertRedirect(route('admin.roles.index'));

        $role = Role::query()->where('name', 'repostero')->firstOrFail();

        $this->assertTrue($role->hasPermissionTo(AdminPermissions::DASHBOARD_VIEW));
        $this->assertTrue($role->hasPermissionTo(AdminPermissions::ROLES_VIEW));
    }

    public function test_admin_can_update_a_role_and_its_permissions(): void
    {
        $role = Role::query()->where('name', AdminPermissions::ROLE_CUSTOMER)->firstOrFail();

        $response = $this->actingAs($this->admin())->put(route('admin.roles.update', $role), [
            'name' => AdminPermissions::ROLE_CUSTOMER,
            'permissions' => [AdminPermissions::DASHBOARD_VIEW],
        ]);

        $response->assertRedirect(route('admin.roles.index'));

        $this->assertTrue($role->fresh()->hasPermissionTo(AdminPermissions::DASHBOARD_VIEW));
    }

    public function test_protected_admin_role_cannot_be_deleted(): void
    {
        $role = Role::query()->where('name', AdminPermissions::ROLE_ADMIN)->firstOrFail();

        $response = $this->actingAs($this->admin())->delete(route('admin.roles.destroy', $role));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['name' => AdminPermissions::ROLE_ADMIN]);
    }

    public function test_role_with_assigned_users_cannot_be_deleted(): void
    {
        $role = Role::query()->where('name', AdminPermissions::ROLE_SELLER)->firstOrFail();
        $user = User::factory()->create();
        $user->assignRole($role);

        $response = $this->actingAs($this->admin())->delete(route('admin.roles.destroy', $role));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['name' => AdminPermissions::ROLE_SELLER]);
    }

    public function test_user_without_permissions_cannot_access_admin_sections(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.roles.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.permissions.index'))->assertForbidden();
    }
}
