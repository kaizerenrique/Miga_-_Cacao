<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Permission;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $salesStatuses = [
            Order::STATUS_PAID,
            Order::STATUS_PREPARING,
            Order::STATUS_READY,
            Order::STATUS_SHIPPED,
            Order::STATUS_DELIVERED,
        ];

        $pendingStatuses = [
            Order::STATUS_PENDING,
            Order::STATUS_PAYMENT_REVIEW,
            Order::STATUS_PAYMENT_REJECTED,
        ];

        return view('admin.dashboard', [
            'rolesCount' => Role::query()->where('guard_name', AdminPermissions::GUARD)->count(),
            'permissionsCount' => Permission::query()->where('guard_name', AdminPermissions::GUARD)->count(),
            'usersCount' => User::query()->count(),
            'categoriesCount' => Category::query()->count(),
            'productsCount' => Product::query()->count(),
            'ordersCount' => Order::query()->count(),
            'pendingOrdersCount' => Order::query()->whereIn('status', $pendingStatuses)->count(),
            'monthOrdersCount' => Order::query()->whereBetween('created_at', [$monthStart, $monthEnd])->count(),
            'monthSalesUsd' => (float) Order::query()
                ->whereIn('status', $salesStatuses)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('total_usd'),
            'recentOrders' => Order::query()
                ->with('latestPayment')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->take(5)
                ->get(),
        ]);
    }
}
