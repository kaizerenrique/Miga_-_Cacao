<?php

namespace App\Livewire\Admin;

use App\Models\PaymentMethod;
use App\Models\PhoneNumber;
use App\Support\AdminPermissions;
use App\Support\PaymentMethods;
use Closure;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Kaizerenrique\Venezuelageo\Rules\BancoCode;
use Kaizerenrique\Venezuelageo\Venezuelageo;
use Livewire\Attributes\Computed;
use Livewire\Component;

class PaymentMethodsManager extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public string $type = PaymentMethod::TYPE_PAGO_MOVIL;

    public string $label = '';

    public string $instructions = '';

    public bool $isActive = true;

    public string $sortOrder = '0';

    public string $bankCode = '';

    public string $documentType = 'cedula';

    public string $documentNumber = '';

    public string $holderName = '';

    public string $phonePrefix = '0412';

    public string $phoneNumber = '';

    public string $accountNumber = '';

    public string $paypalEmail = '';

    public string $paypalClientId = '';

    public string $paypalClientSecret = '';

    public string $paypalMode = 'sandbox';

    public bool $hasPaypalClientSecret = false;

    public string $binancePayId = '';

    public string $binanceRecipientName = '';

    public string $binanceApiKey = '';

    public string $binanceApiSecret = '';

    public bool $hasBinanceApiSecret = false;

    public ?string $statusMessage = null;

    #[Computed]
    public function pagoMovilMethods(): Collection
    {
        return $this->methodsByType(PaymentMethod::TYPE_PAGO_MOVIL);
    }

    #[Computed]
    public function transferMethods(): Collection
    {
        return $this->methodsByType(PaymentMethod::TYPE_TRANSFER);
    }

    #[Computed]
    public function paypalMethod(): ?PaymentMethod
    {
        return PaymentMethod::query()->ofType(PaymentMethod::TYPE_PAYPAL)->orderBy('id')->first();
    }

    #[Computed]
    public function binanceMethod(): ?PaymentMethod
    {
        return PaymentMethod::query()->ofType(PaymentMethod::TYPE_BINANCE)->orderBy('id')->first();
    }

    #[Computed]
    public function bancos(): Collection
    {
        return $this->geo()->bancos();
    }

    public function openCreate(string $type): void
    {
        $this->authorizePermission(AdminPermissions::PAYMENTS_CREATE);

        if (! array_key_exists($type, PaymentMethods::TYPES)) {
            abort(404);
        }

        if (PaymentMethods::isSingleConfigType($type)) {
            $existing = PaymentMethod::query()->ofType($type)->first();

            if ($existing) {
                $this->openEdit($existing->id);

                return;
            }
        }

        $this->resetForm();
        $this->type = $type;
        $this->showModal = true;
        $this->statusMessage = null;
    }

    public function openEdit(int $id): void
    {
        $this->authorizePermission(AdminPermissions::PAYMENTS_EDIT);

        $method = PaymentMethod::query()->findOrFail($id);

        $this->resetForm();
        $this->fillForm($method);
        $this->editingId = $method->id;
        $this->showModal = true;
        $this->statusMessage = null;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingId = null;
        $this->resetValidation();
    }

    public function save(): void
    {
        $method = $this->editingId ? PaymentMethod::query()->findOrFail($this->editingId) : null;

        $this->authorizePermission($method ? AdminPermissions::PAYMENTS_EDIT : AdminPermissions::PAYMENTS_CREATE);

        if ($method) {
            $this->type = $method->type;
        }

        $this->normalizeNumbers();

        $validated = $this->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes(),
        );

        $data = [
            'type' => $this->type,
            'label' => filled($validated['label'] ?? null) ? trim($validated['label']) : null,
            'config' => $this->buildConfig($method),
            'instructions' => filled($validated['instructions'] ?? null) ? trim($validated['instructions']) : null,
            'is_active' => (bool) $this->isActive,
            'sort_order' => (int) ($validated['sortOrder'] ?? 0),
        ];

        if ($method) {
            $method->update($data);
        } else {
            PaymentMethod::query()->create($data);
        }

        $this->statusMessage = $method
            ? 'Método de pago actualizado correctamente.'
            : 'Método de pago agregado correctamente.';

        $this->resetForm();
        $this->showModal = false;
        $this->forgetComputed();
    }

    public function deleteMethod(int $id): void
    {
        $this->authorizePermission(AdminPermissions::PAYMENTS_DELETE);

        $method = PaymentMethod::query()->findOrFail($id);
        $method->delete();

        if ($this->editingId === $id) {
            $this->closeModal();
        }

        $this->statusMessage = 'Método de pago eliminado correctamente.';
        $this->forgetComputed();
    }

    public function bankName(?string $code): string
    {
        if (blank($code)) {
            return 'Sin banco';
        }

        return $this->geo()->banco($code)?->nombre ?? $code;
    }

    public function modalTitle(): string
    {
        $label = PaymentMethods::typeLabel($this->type);

        return $this->editingId ? "Editar {$label}" : "Agregar {$label}";
    }

    public function modalsForType(string $type): bool
    {
        return $this->type === $type;
    }

    private function methodsByType(string $type): Collection
    {
        return PaymentMethod::query()
            ->ofType($type)
            ->orderBy('sort_order')
            ->orderBy('label')
            ->orderBy('id')
            ->get();
    }

    private function fillForm(PaymentMethod $method): void
    {
        $config = $method->config ?? [];

        $this->type = $method->type;
        $this->label = (string) ($method->label ?? '');
        $this->instructions = (string) ($method->instructions ?? '');
        $this->isActive = (bool) $method->is_active;
        $this->sortOrder = (string) ($method->sort_order ?? 0);

        $this->bankCode = (string) ($config['bank_code'] ?? '');
        $this->documentType = (string) ($config['document_type'] ?? 'cedula');
        $this->documentNumber = (string) ($config['document_number'] ?? '');
        $this->holderName = (string) ($config['holder_name'] ?? '');
        $this->phonePrefix = (string) ($config['phone_prefix'] ?? '0412');
        $this->phoneNumber = (string) ($config['phone_number'] ?? '');
        $this->accountNumber = (string) ($config['account_number'] ?? '');

        $this->paypalEmail = (string) ($config['email'] ?? '');
        $this->paypalClientId = (string) ($config['client_id'] ?? '');
        $this->paypalClientSecret = '';
        $this->paypalMode = (string) ($config['mode'] ?? 'sandbox');
        $this->hasPaypalClientSecret = filled($config['client_secret'] ?? null);

        $this->binancePayId = (string) ($config['pay_id'] ?? '');
        $this->binanceRecipientName = (string) ($config['recipient_name'] ?? '');
        $this->binanceApiKey = (string) ($config['api_key'] ?? '');
        $this->binanceApiSecret = '';
        $this->hasBinanceApiSecret = filled($config['api_secret'] ?? null);
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId',
            'label',
            'instructions',
            'sortOrder',
            'bankCode',
            'documentNumber',
            'holderName',
            'phoneNumber',
            'accountNumber',
            'paypalEmail',
            'paypalClientId',
            'paypalClientSecret',
            'binancePayId',
            'binanceRecipientName',
            'binanceApiKey',
            'binanceApiSecret',
            'hasPaypalClientSecret',
            'hasBinanceApiSecret',
        ]);

        $this->sortOrder = '0';
        $this->isActive = true;
        $this->documentType = 'cedula';
        $this->phonePrefix = '0412';
        $this->paypalMode = 'sandbox';
        $this->resetValidation();
    }

    private function normalizeNumbers(): void
    {
        if ($this->type === PaymentMethod::TYPE_PAGO_MOVIL) {
            $this->phoneNumber = preg_replace('/\D+/', '', $this->phoneNumber) ?? '';
        }

        if (in_array($this->type, [PaymentMethod::TYPE_PAGO_MOVIL, PaymentMethod::TYPE_TRANSFER], true)) {
            $this->documentNumber = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $this->documentNumber) ?? '');
        }

        if ($this->type === PaymentMethod::TYPE_TRANSFER) {
            $this->accountNumber = preg_replace('/\D+/', '', $this->accountNumber) ?? '';
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        $rules = [
            'label' => ['nullable', 'string', 'max:100'],
            'instructions' => ['nullable', 'string', 'max:1000'],
            'isActive' => ['boolean'],
            'sortOrder' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];

        if (in_array($this->type, [PaymentMethod::TYPE_PAGO_MOVIL, PaymentMethod::TYPE_TRANSFER], true)) {
            $rules['bankCode'] = ['required', new BancoCode];
            $rules['documentType'] = ['required', Rule::in(array_keys(PaymentMethods::DOCUMENT_TYPES))];
            $rules['documentNumber'] = [
                'required',
                'string',
                'max:20',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $value = (string) $value;

                    if ($this->documentType === 'rif') {
                        if (! preg_match('/^[VEJGP]?\d{8,9}$/', $value)) {
                            $fail('Ingresa un RIF válido (letra opcional y entre 8 y 9 dígitos).');
                        }

                        return;
                    }

                    if (! preg_match('/^[VE]?\d{6,9}$/', $value)) {
                        $fail('Ingresa una cédula válida (letra opcional y entre 6 y 9 dígitos).');
                    }
                },
            ];
            $rules['holderName'] = ['required', 'string', 'max:255'];
        }

        if ($this->type === PaymentMethod::TYPE_PAGO_MOVIL) {
            $rules['phonePrefix'] = ['required', Rule::in(PhoneNumber::PREFIXES)];
            $rules['phoneNumber'] = ['required', 'string', 'regex:/^\d{7}$/'];
        }

        if ($this->type === PaymentMethod::TYPE_TRANSFER) {
            $rules['accountNumber'] = ['required', 'string', 'regex:/^\d{20}$/'];
        }

        if ($this->type === PaymentMethod::TYPE_PAYPAL) {
            $rules['paypalEmail'] = ['required', 'email', 'max:255'];
            $rules['paypalMode'] = ['required', Rule::in(['sandbox', 'live'])];
            $rules['paypalClientId'] = ['nullable', 'string', 'max:255'];
            $rules['paypalClientSecret'] = ['nullable', 'string', 'max:500'];
        }

        if ($this->type === PaymentMethod::TYPE_BINANCE) {
            $rules['binancePayId'] = ['required', 'string', 'max:255'];
            $rules['binanceRecipientName'] = ['nullable', 'string', 'max:255'];
            $rules['binanceApiKey'] = ['nullable', 'string', 'max:500'];
            $rules['binanceApiSecret'] = ['nullable', 'string', 'max:500'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'phonePrefix.in' => 'Selecciona un prefijo de operador válido.',
            'phoneNumber.regex' => 'El número de teléfono debe contener exactamente 7 dígitos.',
            'accountNumber.regex' => 'El número de cuenta debe contener exactamente 20 dígitos.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function attributes(): array
    {
        return [
            'label' => 'alias',
            'instructions' => 'instrucciones',
            'isActive' => 'estado',
            'sortOrder' => 'orden',
            'bankCode' => 'banco',
            'phonePrefix' => 'prefijo telefónico',
            'phoneNumber' => 'número de teléfono',
            'documentType' => 'tipo de documento',
            'documentNumber' => 'número de documento',
            'holderName' => 'titular',
            'accountNumber' => 'número de cuenta',
            'paypalEmail' => 'correo de PayPal',
            'paypalClientId' => 'Client ID',
            'paypalClientSecret' => 'Client Secret',
            'paypalMode' => 'modo',
            'binancePayId' => 'Pay ID o correo de Binance',
            'binanceRecipientName' => 'destinatario',
            'binanceApiKey' => 'API Key',
            'binanceApiSecret' => 'API Secret',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildConfig(?PaymentMethod $existing): array
    {
        return match ($this->type) {
            PaymentMethod::TYPE_PAGO_MOVIL => [
                'bank_code' => $this->bankCode,
                'phone_prefix' => $this->phonePrefix,
                'phone_number' => $this->phoneNumber,
                'document_type' => $this->documentType,
                'document_number' => $this->documentNumber,
                'holder_name' => trim($this->holderName),
            ],
            PaymentMethod::TYPE_TRANSFER => [
                'bank_code' => $this->bankCode,
                'document_type' => $this->documentType,
                'document_number' => $this->documentNumber,
                'holder_name' => trim($this->holderName),
                'account_number' => $this->accountNumber,
            ],
            PaymentMethod::TYPE_PAYPAL => [
                'email' => trim($this->paypalEmail),
                'client_id' => filled($this->paypalClientId) ? trim($this->paypalClientId) : null,
                'client_secret' => filled($this->paypalClientSecret)
                    ? $this->paypalClientSecret
                    : $existing?->configValue('client_secret'),
                'mode' => $this->paypalMode,
            ],
            PaymentMethod::TYPE_BINANCE => [
                'pay_id' => trim($this->binancePayId),
                'recipient_name' => filled($this->binanceRecipientName) ? trim($this->binanceRecipientName) : null,
                'api_key' => filled($this->binanceApiKey) ? trim($this->binanceApiKey) : null,
                'api_secret' => filled($this->binanceApiSecret)
                    ? $this->binanceApiSecret
                    : $existing?->configValue('api_secret'),
            ],
            default => [],
        };
    }

    private function authorizePermission(string $permission): void
    {
        if (! auth()->user()?->can($permission)) {
            abort(403);
        }
    }

    private function forgetComputed(): void
    {
        unset(
            $this->pagoMovilMethods,
            $this->transferMethods,
            $this->paypalMethod,
            $this->binanceMethod,
        );
    }

    private function geo(): Venezuelageo
    {
        return app(Venezuelageo::class);
    }

    public function render()
    {
        return view('livewire.admin.payment-methods-manager');
    }
}
