<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\Roster;
use App\Models\GeneratedCode;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function LandingPage()
    {
        //
    }

    public function Login(): Response
    {
        return Inertia::render('auth/Login', [
            'canResetPassword' => \Laravel\Fortify\Features::enabled(
                \Laravel\Fortify\Features::resetPasswords()
            ),
            'status' => session('status'),
        ]);
    }

    public function Register(): Response
    {
        return Inertia::render('auth/Register', [
            'passwordRules' => \Illuminate\Validation\Rules\Password::defaults()
                ->toPasswordRulesString(),
        ]);
    }



    public function Logout()
    {
        //handled in fortify
    }

    public function GenerateFamilyCode(): JsonResponse
    {
        $familyCode = GeneratedCode::generate();

        return response()->json(['family_code' => $familyCode]);
    }

    public function ViewSchedule(Request $request): Response
    {
        $offset = max((int) $request->query('offset', 0), 0);
        $canCreateRoster = in_array(
            Auth::user()?->role?->role_name,
            [UserRole::ADMIN->value, UserRole::SUPERVISOR->value],
            true,
        );
        $rosterStaff = new Collection();

        if ($canCreateRoster) {
            $rosterStaff = Employee::query()
                ->with([
                    'user:user_id,first_name,last_name,role_id',
                    'user.role:role_id,role_name',
                ])
                ->whereHas('user.role', fn ($query) => $query->whereIn('role_name', [
                    UserRole::SUPERVISOR->value,
                    UserRole::DOCTOR->value,
                    UserRole::CAREGIVER->value,
                ]))
                ->orderBy(Employee::EMPLOYEE_ID)
                ->get()
                ->map(fn (Employee $employee): array => [
                    'id' => $employee->getKey(),
                    'name' => trim(
                        ($employee->user?->first_name ?? '') . ' ' .
                        ($employee->user?->last_name ?? '')
                    ),
                    'role' => $employee->user?->role?->role_name,
                ]);
        }

        $rosters = Roster::query()
            ->with([
                'supervisor.user',
                'doctor.user',
                'caregiver1.user',
                'caregiver2.user',
                'caregiver3.user',
                'caregiver4.user',
            ])
            ->orderByDesc(Roster::DATE)
            ->offset($offset)
            ->limit(21)
            ->get();

        $hasMore = $rosters->count() > 20;

        $rosters = $rosters
            ->take(20)
            ->map(function (Roster $roster): array {
                $employeeName = function ($employee): string {
                    $user = $employee?->user;

                    return trim(($user?->first_name ?? '') . ' ' . ($user?->last_name ?? ''));
                };

                return [
                    'date' => $roster->date instanceof \DateTimeInterface
                        ? $roster->date->format('Y-m-d')
                        : (string) $roster->date,
                    'supervisor' => $employeeName($roster->supervisor),
                    'doctor' => $employeeName($roster->doctor),
                    'caregiver_1' => $employeeName($roster->caregiver1),
                    'caregiver_2' => $employeeName($roster->caregiver2),
                    'caregiver_3' => $employeeName($roster->caregiver3),
                    'caregiver_4' => $employeeName($roster->caregiver4),
                ];
            });

        return Inertia::render('shared/Roster', [
            'rosters' => $rosters,
            'hasMore' => $hasMore,
            'canCreateRoster' => $canCreateRoster,
            'showCreateRoster' => $canCreateRoster && $request->boolean('create'),
            'defaultRosterDate' => today()->toDateString(),
            'supervisors' => $rosterStaff->where('role', UserRole::SUPERVISOR->value)
                ->map(fn (array $person): array => ['id' => $person['id'], 'name' => $person['name']])
                ->values()
                ->all(),
            'doctors' => $rosterStaff->where('role', UserRole::DOCTOR->value)
                ->map(fn (array $person): array => ['id' => $person['id'], 'name' => $person['name']])
                ->values()
                ->all(),
            'caregivers' => $rosterStaff->where('role', UserRole::CAREGIVER->value)
                ->map(fn (array $person): array => ['id' => $person['id'], 'name' => $person['name']])
                ->values()
                ->all(),
        ]);
    }
}
