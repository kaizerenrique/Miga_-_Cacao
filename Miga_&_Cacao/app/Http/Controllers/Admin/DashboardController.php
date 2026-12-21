<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'rolesCount' => Role::query()->where('guard_name', AdminPermissions::GUARD)->count(),
            'permissionsCount' => Permission::query()->where('guard_name', AdminPermissions::GUARD)->count(),
            'usersCount' => User::query()->count(),
        ]);
    }
}
