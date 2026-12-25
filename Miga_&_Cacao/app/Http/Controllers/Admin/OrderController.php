<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Services\OrderManager;
use App\Support\PaymentMethods;
use App\Support\StoreAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly StoreAddress $storeAddress) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $paymentType = trim((string) $request->query('payment_type', ''));
        $from = $this->sanitizeDate($request->query('from'));
        $to = $this->sanitizeDate($request->query('to'));

        if (! array_key_exists($status, Order::STATUSES)) {
            $status = '';
        }

        if (! array_key_exists($paymentType, PaymentMethods::TYPES)) {
            $paymentType = '';
        }

        $orders = Order::query()
            ->with(['user', 'latestPayment'])
            ->withCount('items')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('customer_phone_number', 'like', "%{$search}%");
            }))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($paymentType !== '', fn ($query) => $query->whereHas(
                'payments',
                fn ($query) => $query->where('type', $paymentType),
            ))
            ->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'search' => $search,
            'statusFilter' => $status,
            'paymentTypeFilter' => $paymentType,
            'from' => $from,
            'to' => $to,
            'statuses' => Order::STATUSES,
            'paymentTypes' => PaymentMethods::TYPES,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load([
            'user',
            'items.product',
            'payments' => fn ($query) => $query->with(['paymentMethod', 'verifiedBy'])->latest('id'),
        ]);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
            'storeAddress' => $this->storeAddress->summary(),
        ]);
    }

    public function updateStatus(Request $request, Order $order, OrderManager $manager): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'status' => 'estado',
            'admin_notes' => 'notas internas',
        ]);

        $previousStatus = $order->status;

        try {
            $updated = $manager->updateStatus($order, $validated['status'], $validated['admin_notes'] ?? null);
        } catch (ValidationException $exception) {
            return back()->withInput()->with('error', $exception->validator->errors()->first());
        }

        $message = $updated->status === Order::STATUS_CANCELLED && $previousStatus !== Order::STATUS_CANCELLED
            ? "Pedido {$updated->number} cancelado. El stock reservado fue restaurado."
            : "Pedido {$updated->number} actualizado correctamente.";

        return redirect()
            ->route('admin.orders.show', $updated)
            ->with('success', $message);
    }

    public function approvePayment(Request $request, Order $order, OrderPayment $payment, OrderManager $manager): RedirectResponse
    {
        abort_unless((int) $payment->order_id === (int) $order->id, 404);

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'review_notes' => 'nota de verificación',
        ]);

        try {
            $manager->approvePayment($order, $payment, $request->user(), $validated['review_notes'] ?? null);
        } catch (ValidationException $exception) {
            return back()->with('error', $exception->validator->errors()->first());
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pago aprobado. El pedido fue marcado como pagado.');
    }

    public function rejectPayment(Request $request, Order $order, OrderPayment $payment, OrderManager $manager): RedirectResponse
    {
        abort_unless((int) $payment->order_id === (int) $order->id, 404);

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'review_notes' => 'motivo del rechazo',
        ]);

        try {
            $manager->rejectPayment($order, $payment, $request->user(), $validated['review_notes'] ?? null);
        } catch (ValidationException $exception) {
            return back()->with('error', $exception->validator->errors()->first());
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pago rechazado. El pedido quedó marcado como pago rechazado.');
    }

    private function sanitizeDate(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        $date = \DateTimeImmutable::createFromFormat('Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value ? $value : null;
    }
}
