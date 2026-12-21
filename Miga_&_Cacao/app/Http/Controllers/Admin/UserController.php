<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $roleFilter = trim((string) $request->query('role', ''));
        $phoneDigits = preg_replace('/\D+/', '', $search);
        $phoneTail = $phoneDigits !== '' && strlen($phoneDigits) >= 7
            ? substr($phoneDigits, -7)
            : $phoneDigits;

        $users = User::query()
            ->with(['roles', 'phone'])
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search, $phoneDigits, $phoneTail) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");

                if ($phoneTail !== '') {
                    $query->orWhereHas('phone', fn ($phone) => $phone
                        ->where('number', 'like', "%{$phoneTail}%")
                        ->orWhere('prefix', 'like', "%{$phoneDigits}%"));
                }
            }))
            ->when($roleFilter !== '', fn ($query) => $query->whereHas('roles', fn ($roles) => $roles->where('name', $roleFilter)))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'roleFilter' => $roleFilter,
            'roles' => $this->assignableRoles(),
            'currentUserId' => $request->user()->id,
            'adminCount' => $this->adminCount(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'user' => new User,
            'roles' => $this->assignableRoles(),
            'userRoles' => [],
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $user->forceFill(['email_verified_at' => now()])->save();
        $user->phone()->create([
            'prefix' => $validated['phone_prefix'],
            'number' => $validated['phone_number'],
        ]);
        $user->syncRoles($validated['roles'] ?? []);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Usuario «{$user->name}» creado correctamente.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $this->assignableRoles(),
            'userRoles' => $user->getRoleNames()->all(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $selectedRoles = $validated['roles'] ?? [];

        $wasAdmin = $user->hasRole(AdminPermissions::ROLE_ADMIN, AdminPermissions::GUARD);
        $remainsAdmin = in_array(AdminPermissions::ROLE_ADMIN, $selectedRoles, true);

        if ($wasAdmin && ! $remainsAdmin) {
            if ($request->user()->is($user)) {
                return back()
                    ->withInput()
                    ->withErrors(['roles' => 'No puedes quitarte el rol de administrador a ti mismo.']);
            }

            if ($this->adminCount() <= 1) {
                return back()
                    ->withInput()
                    ->withErrors(['roles' => 'Debe existir al menos un usuario con el rol de administrador.']);
            }
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (filled($validated['password'] ?? null)) {
            $user->update(['password' => $validated['password']]);
        }

        if (filled($validated['phone_prefix'] ?? null) && filled($validated['phone_number'] ?? null)) {
            $user->phone()->updateOrCreate([], [
                'prefix' => $validated['phone_prefix'],
                'number' => $validated['phone_number'],
            ]);
        }

        $user->syncRoles($selectedRoles);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Usuario «{$user->name}» actualizado correctamente.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta desde este panel.');
        }

        if ($user->hasRole(AdminPermissions::ROLE_ADMIN, AdminPermissions::GUARD) && $this->adminCount() <= 1) {
            return back()->with('error', 'No se puede eliminar el último usuario administrador.');
        }

        $userName = $user->name;

        $user->syncRoles([]);
        $user->deleteProfilePhoto();
        $user->tokens()->delete();
        $user->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Usuario «{$userName}» eliminado correctamente.");
    }

    /**
     * @return Collection<int, Role>
     */
    private function assignableRoles(): Collection
    {
        return Role::query()
            ->where('guard_name', AdminPermissions::GUARD)
            ->orderBy('name')
            ->get();
    }

    private function adminCount(): int
    {
        return User::query()
            ->whereHas('roles', fn ($roles) => $roles
                ->where('name', AdminPermissions::ROLE_ADMIN)
                ->where('guard_name', AdminPermissions::GUARD))
            ->count();
    }
}
