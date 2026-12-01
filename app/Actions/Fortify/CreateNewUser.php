<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Services\AdminAlerts;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'status' => ['required', 'in:etudiant,professionnel,enseignant'],
            'organization' => ['required', 'string', 'max:255'],
            'motivation' => ['required', 'string', 'max:500'],
            'password' => $this->passwordRules(),
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'status' => $input['status'],
            'organization' => $input['organization'],
            'motivation' => $input['motivation'],
            'account_status' => 'en_attente',
            'password' => Hash::make($input['password']),
        ]);

        $user->assignRole('membre');

        app(AdminAlerts::class)->newRegistration($user);

        return $user;
    }
}
