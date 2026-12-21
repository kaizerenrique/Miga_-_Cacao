<?php

namespace Tests\Feature\Admin;

use App\Models\Permission;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();
    }

    public function test_admin_can_create_and_update_a_permission(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.permissions.store'), [
            'name' => 'Productos.Crear',
        ]);

        $response->assertRedirect(route('admin.permissions.index'));

        $permission = Permission::query()->where('name', 'productos.crear')->firstOrFail();

        $response = $this->actingAs($this->admin())->put(route('admin.permissions.update', $permission), [
            'name' => 'productos.actualizar',
        ]);

        $response->assertRedirect(route('admin.permissions.index'));
        $this->assertDatabaseHas('permissions', [
            'name' => 'productos.actualizar',
            'guard_name' => AdminPermissions::GUARD,
        ]);
    }

    public function test_permission_assigned_to_a_role_cannot_be_deleted(): void
    {
        $permission = Permission::query()->where('name', AdminPermissions::ROLES_VIEW)->firstOrFail();

        $response = $this->actingAs($this->admin())->delete(route('admin.permissions.destroy', $permission));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('permissions', ['name' => AdminPermissions::ROLES_VIEW]);
    }

    public function test_unassigned_permission_can_be_deleted(): void
    {
        $permission = Permission::create([
            'name' => 'temporal.eliminar',
            'guard_name' => AdminPermissions::GUARD,
        ]);

        $response = $this->actingAs($this->admin())->delete(route('admin.permissions.destroy', $permission));

        $response->assertRedirect(route('admin.permissions.index'));
        $this->assertDatabaseMissing('permissions', ['name' => 'temporal.eliminar']);
    }
}
