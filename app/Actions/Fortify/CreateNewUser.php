<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        $validator = Validator::make($input, [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone_number' => ['required', 'string', 'max:20'],
            'DOB' => ['required', 'date'],
            'password' => $this->passwordRules(),
        ]);

        try {
            $validator->validate();
        } catch (ValidationException $exception) {
            if (isset($validator->failed()['email']['Unique'])) {
                Inertia::flash('toast', [
                    'type' => 'error',
                    'message' => $validator->errors()->first('email'),
                ]);
            }

            throw $exception;
        }

        $user = new User;

        $user->first_name = $input['first_name'];
        $user->last_name = $input['last_name'];
        $user->email = $input['email'];
        $user->phone_number = $input['phone_number'];
        $user->DOB = $input['DOB'];
        $user->password = $input['password'];
        $user->is_approved = null; // Set to null for pending approval

        // Assign the role server-side
        $patientRole = Role::where('role_name', UserRole::PATIENT->value)->firstOrFail();
        $user->role_id = $patientRole->role_id;

        $user->save();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Account created successfully!',
        ]);

        return $user;
    }
}
