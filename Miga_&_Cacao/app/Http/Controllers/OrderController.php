<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\StoreAddress;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly StoreAddress $storeAddress) {}

    public function confirmation(Order $order): View
    {
        abort_unless(auth()->check() && $order->user_id === auth()->id(), 404);

        $order->load(['items', 'payments.paymentMethod']);

        return view('orders.confirmation', [
            'order' => $order,
            'payment' => $order->payments->first(),
            'storeAddress' => $this->storeAddress->summary(),
        ]);
    }
}
