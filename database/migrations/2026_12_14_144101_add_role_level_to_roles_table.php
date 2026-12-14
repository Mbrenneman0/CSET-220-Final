<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->unsignedSmallInteger('role_level')->default(0);
        });

        foreach (
            [
                'admin' => 100,
                'supervisor' => 90,
                'doctor' => 50,
                'caregiver' => 40,
                'patient' => 30,
                'family_member' => 10,
            ] as $roleName => $roleLevel
        ) {
            DB::table('roles')
                ->where('role_name', $roleName)
                ->update(['role_level' => $roleLevel]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('role_level');
        });
    }
};
