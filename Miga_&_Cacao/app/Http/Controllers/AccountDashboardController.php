<?php

namespace App\Http\Controllers;

use App\Support\StoreAddress;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountDashboardController extends Controller
{
    public function __construct(private readonly StoreAddress $storeAddress) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'ordersCount' => $user->orders()->count(),
            'addressesCount' => $user->addresses()->count(),
            'recentOrders' => $user->orders()
                ->with('latestPayment')
                ->withCount('items')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->take(3)
                ->get(),
            'storeAddress' => $this->storeAddress->summary(),
        ]);
    }
}
