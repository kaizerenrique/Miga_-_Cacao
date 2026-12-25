<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderManager
{
    public function __construct(private readonly OrderNotifier $notifier) {}

    public function updateStatus(Order $order, string $status, ?string $adminNotes = null): Order
    {
        if (! array_key_exists($status, Order::STATUSES)) {
            throw ValidationException::withMessages([
                'status' => 'Selecciona un estado válido.',
            ]);
        }

        if ($order->status === Order::STATUS_CANCELLED && $status !== Order::STATUS_CANCELLED) {
            throw ValidationException::withMessages([
                'status' => 'Un pedido cancelado no puede cambiar de estado.',
            ]);
        }

        $previousStatus = $order->status;

        $updated = DB::transaction(function () use ($order, $status, $adminNotes): Order {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

            $notes = $adminNotes !== null ? trim($adminNotes) : '';
            $locked->admin_notes = $notes !== '' ? $notes : null;

            if ($status === Order::STATUS_CANCELLED && $locked->status !== Order::STATUS_CANCELLED) {
                $this->restoreStock($locked);
                $this->rejectPendingPayments($locked);
                $locked->cancelled_at = now();
            }

            $locked->status = $status;
            $locked->save();

            return $locked->refresh();
        });

        if ($updated->status !== $previousStatus) {
            $this->notifier->statusUpdated($updated, $previousStatus);
        }

        return $updated;
    }

    public function approvePayment(Order $order, OrderPayment $payment, User $actor, ?string $notes = null): OrderPayment
    {
        $approved = DB::transaction(function () use ($order, $payment, $actor, $notes): OrderPayment {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $lockedPayment = $lockedOrder->payments()->findOrFail($payment->id);

            if ($lockedOrder->status === Order::STATUS_CANCELLED) {
                throw ValidationException::withMessages([
                    'payment' => 'No se puede verificar el pago de un pedido cancelado.',
                ]);
            }

            $lockedPayment->forceFill([
                'status' => OrderPayment::STATUS_APPROVED,
                'verified_at' => now(),
                'verified_by' => $actor->id,
                'review_notes' => filled($notes) ? trim($notes) : null,
            ])->save();

            if (in_array($lockedOrder->status, [
                Order::STATUS_PENDING,
                Order::STATUS_PAYMENT_REVIEW,
                Order::STATUS_PAYMENT_REJECTED,
            ], true)) {
                $lockedOrder->status = Order::STATUS_PAID;
                $lockedOrder->save();
            }

            return $lockedPayment;
        });

        $this->notifier->paymentReviewed($order->refresh(), $approved);

        return $approved;
    }

    public function rejectPayment(Order $order, OrderPayment $payment, User $actor, ?string $notes = null): OrderPayment
    {
        $rejected = DB::transaction(function () use ($order, $payment, $actor, $notes): OrderPayment {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $lockedPayment = $lockedOrder->payments()->findOrFail($payment->id);

            if ($lockedOrder->status === Order::STATUS_CANCELLED) {
                throw ValidationException::withMessages([
                    'payment' => 'No se puede modificar el pago de un pedido cancelado.',
                ]);
            }

            $lockedPayment->forceFill([
                'status' => OrderPayment::STATUS_REJECTED,
                'verified_at' => now(),
                'verified_by' => $actor->id,
                'review_notes' => filled($notes) ? trim($notes) : $lockedPayment->review_notes,
            ])->save();

            if (in_array($lockedOrder->status, [
                Order::STATUS_PENDING,
                Order::STATUS_PAYMENT_REVIEW,
                Order::STATUS_PAID,
            ], true)) {
                $lockedOrder->status = Order::STATUS_PAYMENT_REJECTED;
                $lockedOrder->save();
            }

            return $lockedPayment;
        });

        $this->notifier->paymentReviewed($order->refresh(), $rejected);

        return $rejected;
    }

    private function restoreStock(Order $order): void
    {
        if ($order->stock_restored_at !== null) {
            return;
        }

        $items = $order->items()
            ->where('type', Product::TYPE_INSUMO)
            ->whereNotNull('product_id')
            ->get();

        foreach ($items as $item) {
            $product = Product::query()->lockForUpdate()->find($item->product_id);

            if ($product) {
                $product->increment('stock', max(0, (int) $item->quantity));
            }
        }

        $order->stock_restored_at = now();
    }

    private function rejectPendingPayments(Order $order): void
    {
        $payments = $order->payments()
            ->whereIn('status', [OrderPayment::STATUS_PENDING, OrderPayment::STATUS_IN_REVIEW])
            ->get();

        foreach ($payments as $payment) {
            $payment->forceFill([
                'status' => OrderPayment::STATUS_REJECTED,
                'verified_at' => now(),
                'review_notes' => filled($payment->review_notes) ? $payment->review_notes : 'Pedido cancelado.',
            ])->save();
        }
    }
}
