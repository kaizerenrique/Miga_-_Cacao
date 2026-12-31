<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderReorder;
use App\Support\StoreAddress;
use Illuminate\Http\RedirectResponse;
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

    public function repeat(Request $request, Order $order, OrderReorder $reorder): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);

        $result = $reorder->repeat($order);

        if ($result['added'] === 0) {
            $skipped = $result['skipped'] !== [] ? ' Productos no disponibles: '.implode(', ', $result['skipped']).'.' : '';

            return back()->with('error', "No pudimos repetir el pedido {$order->number}.{$skipped}");
        }

        $message = "Agregamos {$result['added']} ".($result['added'] === 1 ? 'producto' : 'productos')." del pedido {$order->number} al carrito.";

        if ($result['adjusted'] !== []) {
            $message .= ' Ajustamos cantidades por disponibilidad: '.implode(', ', $result['adjusted']).'.';
        }

        if ($result['skipped'] !== []) {
            $message .= ' No están disponibles: '.implode(', ', $result['skipped']).'.';
        }

        return redirect()
            ->route('cart.index')
            ->with('success', $message);
    }
}
