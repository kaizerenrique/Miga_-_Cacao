<?php

namespace Tests\Feature\Admin;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminPermissions;
use Database\Seeders\AdminAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();
    }

    public function test_admin_can_view_user_management_pages(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();

        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.edit', $user))->assertOk();
    }

    public function test_admin_can_create_a_user_with_roles(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.users.store'), [
            'name' => 'María Pérez',
            'email' => 'maria@example.com',
            'phone_prefix' => '0414',
            'phone_number' => '7654321',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'roles' => [AdminPermissions::ROLE_SELLER],
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'maria@example.com')->firstOrFail();

        $this->assertSame('María Pérez', $user->name);
        $this->assertTrue(Hash::check('Secret1234', $user->password));
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($user->hasRole(AdminPermissions::ROLE_SELLER));
        $this->assertDatabaseHas('phone_numbers', [
            'user_id' => $user->id,
            'prefix' => '0414',
            'number' => '7654321',
        ]);
    }

    public function test_admin_user_creation_validates_the_phone_number(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.users.store'), [
            'name' => 'Bad Phone',
            'email' => 'bad@example.com',
            'phone_prefix' => '0411',
            'phone_number' => '12345',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
        ]);

        $response->assertSessionHasErrors(['phone_prefix', 'phone_number']);
        $this->assertDatabaseMissing('users', ['email' => 'bad@example.com']);
    }

    public function test_admin_can_update_a_user_and_change_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
        ]);

        $response = $this->actingAs($this->admin())->put(route('admin.users.update', $user), [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'phone_prefix' => '0424',
            'phone_number' => '1112233',
            'password' => 'NewSecret123',
            'password_confirmation' => 'NewSecret123',
            'roles' => [AdminPermissions::ROLE_ADMIN],
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $user->refresh();

        $this->assertSame('New Name', $user->name);
        $this->assertSame('new@example.com', $user->email);
        $this->assertTrue(Hash::check('NewSecret123', $user->password));
        $this->assertTrue($user->hasRole(AdminPermissions::ROLE_ADMIN));
        $this->assertDatabaseHas('phone_numbers', [
            'user_id' => $user->id,
            'prefix' => '0424',
            'number' => '1112233',
        ]);
    }

    public function test_admin_can_update_a_user_without_changing_password(): void
    {
        $user = User::factory()->create();
        $originalPassword = $user->password;

        $response = $this->actingAs($this->admin())->put(route('admin.users.update', $user), [
            'name' => 'Updated Name',
            'email' => $user->email,
            'password' => '',
            'password_confirmation' => '',
            'roles' => [],
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $user->refresh();

        $this->assertSame('Updated Name', $user->name);
        $this->assertSame($originalPassword, $user->password);
        $this->assertCount(0, $user->roles);
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_cannot_remove_their_own_admin_role(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'roles' => [AdminPermissions::ROLE_SELLER],
        ]);

        $response->assertSessionHasErrors('roles');
        $this->assertTrue($admin->fresh()->hasRole(AdminPermissions::ROLE_ADMIN));
    }

    public function test_admin_can_delete_another_user(): void
    {
        $user = User::factory()->create();
        $user->assignRole(AdminPermissions::ROLE_CUSTOMER);

        $response = $this->actingAs($this->admin())->delete(route('admin.users.destroy', $user));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('model_has_roles', ['model_id' => $user->id]);
    }

    public function test_user_without_permissions_cannot_access_user_management(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.users.store'), [])->assertForbidden();
    }

    public function test_admin_access_seeder_is_idempotent_and_grants_user_permissions(): void
    {
        $this->seed(AdminAccessSeeder::class);
        $this->seed(AdminAccessSeeder::class);

        $this->assertSame(3, Role::count());
        $this->assertSame(count(AdminPermissions::all()), Permission::count());

        $admin = $this->admin();
        $adminRole = Role::findByName(AdminPermissions::ROLE_ADMIN, AdminPermissions::GUARD);

        $this->assertTrue($admin->hasRole(AdminPermissions::ROLE_ADMIN));
        $this->assertTrue($admin->can(AdminPermissions::USERS_VIEW));
        $this->assertTrue($adminRole->hasAllPermissions(AdminPermissions::all()));
    }
}
