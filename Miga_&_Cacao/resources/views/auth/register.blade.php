<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-label for="name" value="{{ __('Name') }}" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="phone_prefix" value="{{ __('Phone') }}" />
                <div class="mt-1 grid grid-cols-[7.5rem_1fr] gap-3">
                    <div>
                        <select
                            id="phone_prefix"
                            name="phone_prefix"
                            class="block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                            required
                        >
                            <option value="" disabled @selected(old('phone_prefix') === null)>Prefijo</option>
                            @foreach (\App\Models\PhoneNumber::PREFIXES as $prefix)
                                <option value="{{ $prefix }}" @selected(old('phone_prefix') === $prefix)>{{ $prefix }}</option>
                            @endforeach
                        </select>
                        <x-input-error for="phone_prefix" class="mt-2" />
                    </div>

                    <div>
                        <x-input
                            id="phone_number"
                            class="block w-full"
                            type="tel"
                            name="phone_number"
                            :value="old('phone_number')"
                            inputmode="numeric"
                            maxlength="7"
                            pattern="[0-9]{7}"
                            placeholder="1234567"
                            required
                            autocomplete="tel-national"
                        />
                        <x-input-error for="phone_number" class="mt-2" />
                    </div>
                </div>
                <p class="mt-2 text-xs text-chocolate/70">
                    Selecciona el prefijo del operador e ingresa los 7 dígitos de tu número.
                </p>
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" required />

                            <div class="ms-2">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-chocolate/80 hover:text-espresso rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-caramel">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-chocolate/80 hover:text-espresso rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-caramel">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-chocolate/80 hover:text-espresso rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-caramel" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-button class="ms-4">
                    {{ __('Register') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
