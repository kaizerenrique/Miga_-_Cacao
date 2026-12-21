@php
    $isEdit = $user->exists;
    $selectedRoles = old('roles', $userRoles ?? []);
    $existingPhone = $isEdit ? $user->phone : null;
    $selectedPhonePrefix = old('phone_prefix', $existingPhone?->prefix);
    $selectedPhoneNumber = old('phone_number', $existingPhone?->number);
@endphp

<x-validation-errors class="mb-6" />

<form
    method="POST"
    action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}"
    class="space-y-8"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
        <div class="border-b border-espresso/10 pb-4">
            <h3 class="font-display text-xl font-semibold text-espresso">Datos de la cuenta</h3>
            <p class="mt-1 text-sm text-chocolate/70">Información básica y credenciales de acceso del usuario.</p>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div>
                <x-label for="name" value="Nombre completo" />
                <x-input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $user->name) }}"
                    class="mt-1 block w-full"
                    required
                    autofocus
                    autocomplete="name"
                />
                <x-input-error for="name" class="mt-2" />
            </div>

            <div>
                <x-label for="email" value="Correo electrónico" />
                <x-input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $user->email) }}"
                    class="mt-1 block w-full"
                    required
                    autocomplete="email"
                />
                <x-input-error for="email" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-label for="phone_prefix" value="Teléfono" />

                <div class="mt-1 grid max-w-md grid-cols-[7.5rem_1fr] gap-3">
                    <div>
                        <label for="phone_prefix" class="sr-only">Prefijo del operador</label>
                        <select
                            id="phone_prefix"
                            name="phone_prefix"
                            class="block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                            @required(! $isEdit)
                        >
                            <option
                                value=""
                                @selected($selectedPhonePrefix === null || $selectedPhonePrefix === '')
                                @disabled(! $isEdit)
                            >
                                {{ $isEdit ? 'Sin teléfono' : 'Prefijo' }}
                            </option>
                            @foreach (\App\Models\PhoneNumber::PREFIXES as $prefix)
                                <option value="{{ $prefix }}" @selected($selectedPhonePrefix === $prefix)>{{ $prefix }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="phone_number" class="sr-only">Número de teléfono</label>
                        <x-input
                            id="phone_number"
                            name="phone_number"
                            type="tel"
                            value="{{ $selectedPhoneNumber }}"
                            class="block w-full"
                            inputmode="numeric"
                            maxlength="7"
                            pattern="[0-9]{7}"
                            placeholder="1234567"
                            autocomplete="tel-national"
                            :required="! $isEdit"
                        />
                    </div>
                </div>

                <p class="mt-2 text-xs text-chocolate/70">
                    {{ $isEdit ? 'Puedes actualizar el teléfono o dejar los campos como están.' : 'Prefijo del operador y 7 dígitos (por ejemplo: 0412 1234567).' }}
                </p>

                <x-input-error for="phone_prefix" class="mt-2" />
                <x-input-error for="phone_number" class="mt-2" />
            </div>

            <div>
                <x-label for="password" :value="$isEdit ? 'Nueva contraseña' : 'Contraseña'" />
                <x-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full"
                    :required="! $isEdit"
                    autocomplete="new-password"
                />

                <p class="mt-2 text-xs text-chocolate/70">
                    {{ $isEdit ? 'Déjala en blanco para conservar la contraseña actual.' : 'Mínimo 8 caracteres.' }}
                </p>

                <x-input-error for="password" class="mt-2" />
            </div>

            <div>
                <x-label for="password_confirmation" value="Confirmar contraseña" />
                <x-input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    :required="! $isEdit"
                    autocomplete="new-password"
                />
            </div>
        </div>

        @if (! $isEdit)
            <p class="mt-5 rounded-xl border border-cacao/15 bg-cream/50 px-4 py-3 text-xs leading-relaxed text-chocolate/75">
                La cuenta se creará con el correo verificado para que pueda iniciar sesión directamente.
            </p>
        @endif
    </div>

    <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
        <div class="border-b border-espresso/10 pb-4">
            <h3 class="font-display text-xl font-semibold text-espresso">Roles del usuario</h3>
            <p class="mt-1 text-sm text-chocolate/70">Selecciona los roles que definen los permisos de esta cuenta.</p>
        </div>

        @if ($isEdit && $user->is(auth()->user()))
            <p class="mt-4 rounded-xl border border-gold/40 bg-gold/10 px-4 py-3 text-xs leading-relaxed text-chocolate">
                Estás editando tu propia cuenta. Por seguridad no puedes quitarte el rol de administrador.
            </p>
        @endif

        @if ($roles->isEmpty())
            <p class="mt-6 text-sm text-chocolate/70">
                Aún no hay roles registrados.
                @can('roles.create')
                    <a href="{{ route('admin.roles.create') }}" class="font-semibold text-cacao underline decoration-caramel decoration-2 underline-offset-4 hover:text-caramel">
                        Crea el primero
                    </a>.
                @endcan
            </p>
        @else
            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ($roles as $role)
                    <label class="flex items-start gap-3 rounded-xl border border-espresso/10 bg-cream/40 p-3.5 transition hover:border-gold/60">
                        <x-checkbox
                            name="roles[]"
                            value="{{ $role->name }}"
                            :checked="in_array($role->name, $selectedRoles, true)"
                            class="mt-0.5"
                        />

                        <span class="min-w-0">
                            <span class="block text-sm font-medium text-espresso">
                                {{ \App\Support\AdminPermissions::roleLabel($role->name) }}
                            </span>
                            <span class="mt-0.5 block font-mono text-[0.68rem] text-chocolate/60">
                                {{ $role->name }}
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
        @endif

        <x-input-error for="roles" class="mt-2" />
        <x-input-error for="roles.*" class="mt-2" />
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3">
        <x-admin.button-link variant="secondary" :href="route('admin.users.index')">
            Cancelar
        </x-admin.button-link>

        <x-button>
            {{ $isEdit ? 'Guardar cambios' : 'Crear usuario' }}
        </x-button>
    </div>
</form>
