@props(['title', 'description' => null, 'eyebrow' => null])

<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="max-w-2xl">
        @if ($eyebrow)
            <p class="text-[0.68rem] font-bold uppercase tracking-[0.24em] text-cacao">{{ $eyebrow }}</p>
        @endif

        <h2 class="mt-2 font-display text-3xl font-semibold leading-tight text-espresso sm:text-[2.1rem]">
            {{ $title }}
        </h2>

        @if ($description)
            <p class="mt-2 text-sm leading-relaxed text-chocolate/75 sm:text-base">
                {{ $description }}
            </p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-3 sm:justify-end">
            {{ $actions }}
        </div>
    @endisset
</div>
