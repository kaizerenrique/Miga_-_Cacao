<div class="min-h-screen flex flex-col sm:justify-center items-center px-4 pt-6 sm:pt-0 bg-cream">
    <div>
        {{ $logo }}
    </div>

    <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-ivory border border-espresso/10 shadow-soft overflow-hidden sm:rounded-2xl">
        {{ $slot }}
    </div>
</div>
