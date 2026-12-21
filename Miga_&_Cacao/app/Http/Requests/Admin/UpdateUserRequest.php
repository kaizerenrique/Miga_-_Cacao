<?php

namespace App\Http\Requests\Admin;

use App\Models\PhoneNumber;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->route('user');
        $userId = $user instanceof User ? $user->getKey() : $user;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'phone_prefix' => ['nullable', 'string', Rule::in(PhoneNumber::PREFIXES), 'required_with:phone_number'],
            'phone_number' => ['nullable', 'string', 'regex:/^\d{7}$/', 'required_with:phone_prefix'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'roles' => ['nullable', 'array'],
            'roles.*' => [
                'string',
                Rule::exists('roles', 'name')->where('guard_name', AdminPermissions::GUARD),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'phone_prefix' => 'prefijo telefónico',
            'phone_number' => 'número de teléfono',
            'password' => 'contraseña',
            'roles' => 'roles',
            'roles.*' => 'rol',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Ya existe un usuario registrado con ese correo electrónico.',
            'phone_prefix.in' => 'Selecciona un prefijo de operador válido.',
            'phone_prefix.required_with' => 'Selecciona el prefijo si ingresas un número de teléfono.',
            'phone_number.regex' => 'El número de teléfono debe contener exactamente 7 dígitos.',
            'phone_number.required_with' => 'Ingresa los 7 dígitos del número de teléfono.',
        ];
    }
}
