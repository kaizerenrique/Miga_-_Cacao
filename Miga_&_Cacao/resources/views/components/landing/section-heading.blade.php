@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'center',
    'tone' => 'light',
])

<div class="{{ $align === 'left' ? 'max-w-2xl' : 'mx-auto max-w-2xl text-center' }}" data-reveal>
    @if ($eyebrow)
        <p class="eyebrow {{ $tone === 'dark' ? 'text-gold' : 'text-cacao' }}">{{ $eyebrow }}</p>
    @endif

    <h2 class="mt-3 font-display text-3xl font-semibold leading-tight sm:text-4xl lg:text-[2.75rem] {{ $tone === 'dark' ? 'text-cream' : 'text-espresso' }}">
        {{ $title }}
    </h2>

    <span class="mt-5 block h-px w-16 rounded-full bg-gold {{ $align === 'left' ? '' : 'mx-auto' }}"></span>

    @if ($description)
        <p class="mt-4 text-base leading-relaxed sm:text-lg {{ $tone === 'dark' ? 'text-cream/70' : 'text-chocolate/75' }}">
            {{ $description }}
        </p>
    @endif
</div>
