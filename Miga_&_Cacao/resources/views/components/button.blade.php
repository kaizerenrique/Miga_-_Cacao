<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-espresso border border-transparent rounded-md font-semibold text-xs text-cream uppercase tracking-widest hover:bg-chocolate focus:bg-chocolate active:bg-chocolate focus:outline-none focus:ring-2 focus:ring-caramel focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
