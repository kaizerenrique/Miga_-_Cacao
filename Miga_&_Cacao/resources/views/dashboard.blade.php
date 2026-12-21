<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-2xl text-espresso leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-ivory border border-espresso/10 overflow-hidden shadow-soft sm:rounded-2xl">
                <x-welcome />
            </div>
        </div>
    </div>
</x-app-layout>
