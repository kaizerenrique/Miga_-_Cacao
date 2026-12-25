<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderCheckout
{
    public function __construct(
        private readonly Cart $cart,
        private readonly BcvExchangeRate $bcvRate,
        private readonly OrderNotifier $notifier,
    ) {}

    /**
     * Create an order from the current cart, reserving stock for physical products.
     *
     * @param  array<string, mixed>  $data
     */
    public function place(User $user, array $data): Order
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Tu carrito está vacío.',
            ]);
        }

        $method = PaymentMethod::query()
            ->active()
            ->find($data['payment_method_id'] ?? null);

        if (! $method) {
            throw ValidationException::withMessages([
                'paymentMethodId' => 'Selecciona un método de pago activo.',
            ]);
        }

        $order = DB::transaction(function () use ($user, $data, $items, $method): Order {
            $products = Product::query()
                ->whereIn('id', $items->pluck('id')->all())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineItems = [];
            $subtotal = 0.0;

            foreach ($items as $item) {
                $product = $products->get($item['id']);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => "El producto «{$item['product']->name}» ya no está disponible.",
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($product->type === Product::TYPE_INSUMO) {
                    $available = (int) ($product->stock ?? 0);

                    if ($quantity > $available) {
                        throw ValidationException::withMessages([
                            'cart' => "No hay stock suficiente de «{$product->name}». Disponible: {$available}.",
                        ]);
                    }
                }

                $lineTotal = round((float) $product->price * $quantity, 2);
                $subtotal += $lineTotal;

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => (float) $product->price,
                    'subtotal' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $rate = $this->bcvRate->current();
            $totalBs = $rate === null ? null : round($subtotal * $rate, 2);

            $order = Order::query()->create([
                'number' => Order::generateNumber(),
                'user_id' => $user->id,
                'status' => Order::STATUS_PAYMENT_REVIEW,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone_prefix' => $data['phone_prefix'],
                'customer_phone_number' => $data['phone_number'],
                'delivery_type' => $data['delivery_type'],
                'delivery_address' => $data['delivery_address'] ?? null,
                'delivery_reference' => $data['delivery_reference'] ?? null,
                'customer_notes' => $data['customer_notes'] ?? null,
                'subtotal_usd' => $subtotal,
                'total_usd' => $subtotal,
                'exchange_rate' => $rate,
                'total_bs' => $totalBs,
            ]);

            foreach ($lineItems as $line) {
                $product = $line['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'type' => $product->type,
                    'unit' => $product->unit,
                    'price_usd' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'subtotal_usd' => $line['subtotal'],
                ]);

                if ($product->type === Product::TYPE_INSUMO) {
                    $product->decrement('stock', $line['quantity']);
                }
            }

            $details = $method->publicConfig();
            $details['instructions'] = $method->instructions;

            $order->payments()->create([
                'payment_method_id' => $method->id,
                'type' => $method->type,
                'label' => $method->displayLabel(),
                'status' => OrderPayment::STATUS_IN_REVIEW,
                'reference' => $data['payment_reference'],
                'proof_path' => $data['proof_path'] ?? null,
                'amount_usd' => $subtotal,
                'amount_bs' => $totalBs,
                'details' => $details,
            ]);

            return $order;
        });

        $this->cart->clear();

        $this->notifier->orderPlaced($order);

        return $order;
    }
}
