@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginación" class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-espresso/10 pt-6 sm:flex-row">
        <p class="text-xs text-chocolate/70">
            Mostrando
            <span class="font-semibold text-espresso">{{ $paginator->firstItem() }}</span>
            –
            <span class="font-semibold text-espresso">{{ $paginator->lastItem() }}</span>
            de
            <span class="font-semibold text-espresso">{{ $paginator->total() }}</span>
            {{ $itemLabel ?? 'productos' }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-full border border-espresso/10 px-4 py-1.5 text-xs font-semibold text-chocolate/40" aria-disabled="true">
                    Anterior
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center rounded-full border border-espresso/15 px-4 py-1.5 text-xs font-semibold text-chocolate transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel">
                    Anterior
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex items-center px-2 py-1.5 text-xs font-semibold text-chocolate/50">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex min-w-8 items-center justify-center rounded-full bg-espresso px-3.5 py-1.5 text-xs font-bold text-cream">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="inline-flex min-w-8 items-center justify-center rounded-full border border-espresso/15 px-3.5 py-1.5 text-xs font-semibold text-chocolate transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center rounded-full border border-espresso/15 px-4 py-1.5 text-xs font-semibold text-chocolate transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel">
                    Siguiente
                </a>
            @else
                <span class="inline-flex items-center rounded-full border border-espresso/10 px-4 py-1.5 text-xs font-semibold text-chocolate/40" aria-disabled="true">
                    Siguiente
                </span>
            @endif
        </div>
    </nav>
@endif
