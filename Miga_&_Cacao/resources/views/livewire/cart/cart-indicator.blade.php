<a
    href="{{ route('cart.index') }}"
    class="relative inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-espresso/15 text-espresso transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel"
    aria-label="Carrito de compras{{ $count > 0 ? ' ('.($count === 1 ? '1 producto' : "{$count} productos").')' : '' }}"
>
    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
    </svg>

    @if ($count > 0)
        <span class="absolute -right-1 -top-1 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-caramel px-1 text-[0.62rem] font-bold leading-none text-espresso">
            {{ $count > 99 ? '99+' : $count }}
        </span>
    @endif
</a>
