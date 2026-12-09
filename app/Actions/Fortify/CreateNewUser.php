<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Enums\UserRole;
use App\Enums\EmergencyRelation;
use App\Models\Role;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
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
            'role' => [
                'required',
                Rule::in([
                    UserRole::PATIENT->value,
                    UserRole::FAMILY_MEMBER->value,
                    UserRole::CAREGIVER->value,
                    UserRole::DOCTOR->value,
                    UserRole::SUPERVISOR->value,
                ]),
            ],
            'emergency_contact' => ['required_if:role,patient', 'string', 'max:255'],
            'emergency_phone' => ['required_if:role,patient', 'string', 'max:20'],
            'emergency_relation' => [
                'required_if:role,patient',
                Rule::in(array_column(EmergencyRelation::cases(), 'value')),
            ],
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
        $role = Role::where('role_name', $input['role'])->firstOrFail();
        $user->role_id = $role->role_id;

        $user->save();

        $familyCode = null;

        if ($input['role'] === UserRole::PATIENT->value) {
            $familyCode = (string) Str::uuid();

            $user->patient()->create([
                Patient::FAMILY_CODE => $familyCode,
                Patient::EMERGENCY_CONTACT => $input['emergency_contact'],
                Patient::EMERGENCY_PHONE => $input['emergency_phone'],
                Patient::EMERGENCY_RELATION => $input['emergency_relation'],
                Patient::ADMISSION_DATE => today(),
            ]);
        }

        $message = 'Account created successfully!';

        if ($familyCode !== null) {
            $message .= " Save your family code: {$familyCode}";
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $message,
        ]);

        return $user;
    }
}
