<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePermissionRequest;
use App\Http\Requests\Admin\UpdatePermissionRequest;
use App\Models\Permission;
use App\Support\AdminPermissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $permissions = Permission::query()
            ->where('guard_name', AdminPermissions::GUARD)
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->withCount('roles')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.permissions.index', [
            'permissions' => $permissions,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.permissions.create', [
            'permission' => new Permission(['guard_name' => AdminPermissions::GUARD]),
        ]);
    }

    public function store(StorePermissionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $permission = Permission::create([
            'name' => $validated['name'],
            'guard_name' => AdminPermissions::GUARD,
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', "Permiso «{$permission->name}» creado correctamente.");
    }

    public function edit(Permission $permission): View
    {
        abort_unless($permission->guard_name === AdminPermissions::GUARD, 404);

        return view('admin.permissions.edit', [
            'permission' => $permission,
        ]);
    }

    public function update(UpdatePermissionRequest $request, Permission $permission): RedirectResponse
    {
        abort_unless($permission->guard_name === AdminPermissions::GUARD, 404);

        $validated = $request->validated();

        $permission->update(['name' => $validated['name']]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', "Permiso «{$permission->name}» actualizado correctamente.");
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        abort_unless($permission->guard_name === AdminPermissions::GUARD, 404);

        if ($permission->roles()->exists()) {
            return back()->with('error', 'No se puede eliminar un permiso asignado a uno o más roles.');
        }

        $permissionName = $permission->name;
        $permission->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', "Permiso «{$permissionName}» eliminado correctamente.");
    }
}
