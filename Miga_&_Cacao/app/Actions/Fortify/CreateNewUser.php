<?php

namespace App\Actions\Fortify;

use App\Models\PhoneNumber;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone_prefix' => ['required', 'string', Rule::in(PhoneNumber::PREFIXES)],
            'phone_number' => ['required', 'string', 'regex:/^\d{7}$/'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);

        $user->phone()->create([
            'prefix' => $input['phone_prefix'],
            'number' => $input['phone_number'],
        ]);

        $user->assignRole(
            Role::findOrCreate(AdminPermissions::ROLE_CUSTOMER, AdminPermissions::GUARD)
        );

        return $user;
    }
}
