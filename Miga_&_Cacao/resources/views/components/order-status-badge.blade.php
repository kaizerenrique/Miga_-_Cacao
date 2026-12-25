@use('App\Models\Order')

@props(['status', 'label' => null])

@php
    $classes = match ($status) {
        Order::STATUS_PAYMENT_REVIEW => 'bg-gold/25 text-chocolate',
        Order::STATUS_PAYMENT_REJECTED, Order::STATUS_CANCELLED => 'bg-red-50 text-red-700',
        Order::STATUS_PAID, Order::STATUS_DELIVERED => 'bg-cacao/10 text-cacao',
        Order::STATUS_PREPARING, Order::STATUS_READY, Order::STATUS_SHIPPED => 'bg-cream text-cacao',
        default => 'bg-cream/70 text-chocolate/70',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex rounded-full px-2.5 py-1 text-[0.62rem] font-bold uppercase tracking-[0.12em] '.$classes]) }}>
    {{ $label ?? (Order::STATUSES[$status] ?? $status) }}
</span>
