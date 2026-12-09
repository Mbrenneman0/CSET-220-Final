<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Roster;
use App\Models\Employee;
use App\Models\Patient;
use App\Models\User;
use App\Models\Role;
use App\Enums\UserRole;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;

class RosterSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::with('user.role')
            ->whereHas('user', function ($query) {
                $query->where(User::IS_APPROVED, true);
            })
            ->get();

        $supervisors = $employees->filter(
            fn ($employee) =>
                $employee->user->role->role_name
                    === UserRole::SUPERVISOR->value
        );

        $doctors = $employees->filter(
            fn ($employee) =>
                $employee->user->role->role_name
                    === UserRole::DOCTOR->value
        );

        $caregivers = $employees->filter(
            fn ($employee) =>
                $employee->user->role->role_name
                    === UserRole::CAREGIVER->value
        );

        $start = Carbon::parse(
            Patient::min(Patient::ADMISSION_DATE)
        );

        $end = today()->addDays(30);

        foreach (CarbonPeriod::create($start, $end) as $date) {

            $selected = $caregivers->random(4)->values();

            Roster::create([
                Roster::DATE => $date->toDateString(),
                Roster::SUPERVISOR_ID => $supervisors->random()->getKey(),
                Roster::DOCTOR_ID => $doctors->random()->getKey(),
                Roster::CAREGIVER_1 => $selected[0]->getKey(),
                Roster::CAREGIVER_2 => $selected[1]->getKey(),
                Roster::CAREGIVER_3 => $selected[2]->getKey(),
                Roster::CAREGIVER_4 => $selected[3]->getKey(),
            ]);
        }
    }
}