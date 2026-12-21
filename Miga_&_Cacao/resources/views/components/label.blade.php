@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-chocolate']) }}>
    {{ $value ?? $slot }}
</label>
