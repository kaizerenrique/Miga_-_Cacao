<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Support\AdminPermissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $roles = Role::query()
            ->where('guard_name', AdminPermissions::GUARD)
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->with('permissions')
            ->withCount('users')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.roles.index', [
            'roles' => $roles,
            'search' => $search,
            'adminRole' => AdminPermissions::ROLE_ADMIN,
        ]);
    }

    public function create(): View
    {
        return view('admin.roles.create', [
            'role' => new Role(['guard_name' => AdminPermissions::GUARD]),
            'permissionGroups' => $this->permissionGroups(),
            'rolePermissions' => [],
        ]);
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => AdminPermissions::GUARD,
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Rol «{$role->name}» creado correctamente.");
    }

    public function edit(Role $role): View
    {
        abort_unless($role->guard_name === AdminPermissions::GUARD, 404);

        return view('admin.roles.edit', [
            'role' => $role,
            'permissionGroups' => $this->permissionGroups(),
            'rolePermissions' => $role->permissions()->pluck('name')->all(),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === AdminPermissions::GUARD, 404);

        $validated = $request->validated();

        if ($role->name === AdminPermissions::ROLE_ADMIN && $validated['name'] !== AdminPermissions::ROLE_ADMIN) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'El rol administrador no puede renombrarse.']);
        }

        $role->update(['name' => $validated['name']]);
        $role->syncPermissions($validated['permissions'] ?? []);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Rol «{$role->name}» actualizado correctamente.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === AdminPermissions::GUARD, 404);

        if ($role->name === AdminPermissions::ROLE_ADMIN) {
            return back()->with('error', 'El rol administrador no puede eliminarse.');
        }

        if ($role->users()->exists()) {
            return back()->with('error', 'No se puede eliminar un rol que tenga usuarios asignados.');
        }

        $roleName = $role->name;
        $role->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Rol «{$roleName}» eliminado correctamente.");
    }

    /**
     * @return Collection<string, Collection<int, Permission>>
     */
    private function permissionGroups(): Collection
    {
        return Permission::query()
            ->where('guard_name', AdminPermissions::GUARD)
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $permission): string => Str::contains($permission->name, '.')
                ? Str::before($permission->name, '.')
                : 'general');
    }
}
