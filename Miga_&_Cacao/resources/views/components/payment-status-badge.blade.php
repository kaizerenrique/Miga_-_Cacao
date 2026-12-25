@use('App\Models\OrderPayment')

@props(['status', 'label' => null])

@php
    $classes = match ($status) {
        OrderPayment::STATUS_APPROVED => 'bg-cacao/10 text-cacao',
        OrderPayment::STATUS_REJECTED => 'bg-red-50 text-red-700',
        OrderPayment::STATUS_IN_REVIEW => 'bg-gold/25 text-chocolate',
        default => 'bg-cream/70 text-chocolate/70',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex rounded-full px-2.5 py-1 text-[0.62rem] font-bold uppercase tracking-[0.12em] '.$classes]) }}>
    {{ $label ?? (OrderPayment::STATUSES[$status] ?? $status) }}
</span>
