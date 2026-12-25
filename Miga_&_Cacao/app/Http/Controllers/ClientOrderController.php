<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\StoreAddress;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientOrderController extends Controller
{
    public function __construct(private readonly StoreAddress $storeAddress) {}

    public function index(Request $request): View
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with('latestPayment')
            ->withCount('items')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('orders.index', [
            'orders' => $orders,
            'storeAddress' => $this->storeAddress->summary(),
        ]);
    }
}
