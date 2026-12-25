<?php

namespace App\Livewire\Cart;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\PhoneNumber;
use App\Services\BcvExchangeRate;
use App\Services\Cart;
use App\Services\OrderCheckout;
use App\Support\StoreAddress;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Kaizerenrique\Venezuelageo\Venezuelageo;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class CheckoutForm extends Component
{
    use WithFileUploads;

    public string $customerName = '';

    public string $customerEmail = '';

    public string $phonePrefix = '0412';

    public string $phoneNumber = '';

    public string $deliveryType = Order::DELIVERY_PICKUP;

    public string $deliveryAddress = '';

    public string $deliveryReference = '';

    public string $customerNotes = '';

    public ?string $paymentMethodId = null;

    public string $paymentReference = '';

    public $paymentProof = null;

    public ?string $statusMessage = null;

    public function mount(): void
    {
        $user = auth()->user();

        if ($user) {
            $this->customerName = (string) $user->name;
            $this->customerEmail = (string) $user->email;

            $phone = $user->phone;

            if ($phone) {
                $this->phonePrefix = $phone->prefix;
                $this->phoneNumber = $phone->number;
            }
        }

        $defaultMethodId = PaymentMethod::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->value('id');

        $this->paymentMethodId = $defaultMethodId ? (string) $defaultMethodId : null;
    }

    /**
     * @return Collection<int, PaymentMethod>
     */
    #[Computed]
    public function paymentMethods(): Collection
    {
        return PaymentMethod::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function selectedPaymentMethod(): ?PaymentMethod
    {
        if (blank($this->paymentMethodId)) {
            return null;
        }

        return $this->paymentMethods->firstWhere('id', (int) $this->paymentMethodId);
    }

    #[Computed]
    public function cartItems(): Collection
    {
        return app(Cart::class)->items();
    }

    /**
     * @return array{formatted: ?string, line: ?string, reference: ?string, parroquia: ?string, municipio: ?string, ciudad: ?string, estado: ?string}
     */
    #[Computed]
    public function storeAddress(): array
    {
        return app(StoreAddress::class)->summary();
    }

    #[Computed]
    public function subtotalUsd(): float
    {
        return round((float) $this->cartItems->sum(fn (array $item): float => $item['subtotal']), 2);
    }

    #[Computed]
    public function bcvRate(): ?float
    {
        return app(BcvExchangeRate::class)->current();
    }

    #[Computed]
    public function totalBs(): ?float
    {
        $rate = $this->bcvRate;

        return $rate === null ? null : round($this->subtotalUsd * $rate, 2);
    }

    public function updatedPaymentMethodId(): void
    {
        $this->resetErrorBag(['paymentMethodId', 'paymentReference']);
    }

    public function updatedDeliveryType(): void
    {
        $this->resetErrorBag(['deliveryAddress', 'deliveryReference']);
    }

    public function bankName(?string $code): string
    {
        if (blank($code)) {
            return 'Sin banco';
        }

        return app(Venezuelageo::class)->banco($code)?->nombre ?? $code;
    }

    public function placeOrder(): void
    {
        $this->resetErrorBag();
        $this->statusMessage = null;

        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        if (app(Cart::class)->isEmpty()) {
            $this->addError('cart', 'Tu carrito está vacío.');

            return;
        }

        $validated = $this->validate([
            'customerName' => ['required', 'string', 'max:255'],
            'customerEmail' => ['required', 'email', 'max:255'],
            'phonePrefix' => ['required', 'string', Rule::in(PhoneNumber::PREFIXES)],
            'phoneNumber' => ['required', 'string', 'regex:/^\d{7}$/'],
            'deliveryType' => ['required', Rule::in(array_keys(Order::DELIVERY_TYPES))],
            'deliveryAddress' => ['nullable', 'required_if:deliveryType,'.Order::DELIVERY_COORDINATED, 'string', 'max:500'],
            'deliveryReference' => ['nullable', 'string', 'max:500'],
            'customerNotes' => ['nullable', 'string', 'max:1000'],
            'paymentMethodId' => ['required', Rule::exists('payment_methods', 'id')->where('is_active', true)],
            'paymentReference' => ['required', 'string', 'max:255'],
            'paymentProof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ], [
            'phoneNumber.regex' => 'El número de teléfono debe contener exactamente 7 dígitos.',
            'deliveryAddress.required_if' => 'Indica la dirección de entrega para el delivery coordinado.',
            'paymentReference.required' => 'Ingresa la referencia del pago.',
            'paymentMethodId.exists' => 'Selecciona un método de pago activo.',
        ], [
            'customerName' => 'nombre',
            'customerEmail' => 'correo electrónico',
            'phonePrefix' => 'prefijo telefónico',
            'phoneNumber' => 'número de teléfono',
            'deliveryType' => 'tipo de entrega',
            'deliveryAddress' => 'dirección de entrega',
            'deliveryReference' => 'punto de referencia',
            'customerNotes' => 'notas',
            'paymentMethodId' => 'método de pago',
            'paymentReference' => 'referencia del pago',
            'paymentProof' => 'comprobante',
        ]);

        $isDelivery = $validated['deliveryType'] === Order::DELIVERY_COORDINATED;
        $proofDisk = (string) config('orders.proofs.disk', 'local');
        $proofPath = $this->paymentProof?->store('payment-proofs', $proofDisk);

        try {
            $order = app(OrderCheckout::class)->place($user, [
                'customer_name' => $validated['customerName'],
                'customer_email' => $validated['customerEmail'],
                'phone_prefix' => $validated['phonePrefix'],
                'phone_number' => $validated['phoneNumber'],
                'delivery_type' => $validated['deliveryType'],
                'delivery_address' => $isDelivery ? ($validated['deliveryAddress'] ?? null) : null,
                'delivery_reference' => $isDelivery ? ($validated['deliveryReference'] ?? null) : null,
                'customer_notes' => $validated['customerNotes'] ?? null,
                'payment_method_id' => (int) $validated['paymentMethodId'],
                'payment_reference' => $validated['paymentReference'],
                'proof_path' => $proofPath,
            ]);
        } catch (ValidationException $exception) {
            if ($proofPath) {
                Storage::disk($proofDisk)->delete($proofPath);
            }

            foreach ($exception->errors() as $field => $messages) {
                $this->addError($field, $messages[0]);
            }

            unset($this->cartItems, $this->subtotalUsd, $this->totalBs);

            return;
        }

        $this->reset('paymentProof');
        $this->dispatch('cart-updated');
        $this->redirectRoute('orders.confirmation', ['order' => $order]);
    }

    public function render()
    {
        return view('livewire.cart.checkout-form');
    }
}
