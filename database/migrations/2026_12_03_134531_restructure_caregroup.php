<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('care__groups', function (Blueprint $table) {
            $table->dropConstrainedForeignId('caregiver_id');
        });
        Schema::dropIfExists('group__assignments');
        Schema::table('patients', function(Blueprint $table){
            $table
                ->foreignId('group_id')
                ->nullable()
                ->constrained('care__groups', 'group_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropConstrainedForeignId('group_id');
        });

        Schema::table('care__groups', function (Blueprint $table) {
            $table->foreignId('caregiver_id')->constrained('employees', 'employee_id')->cascadeOnDelete();
        });

        Schema::create('group__assignments', function (Blueprint $table) {
            $table->foreignId('group_id')->constrained('care__groups','group_id')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients', 'patient_id')->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['group_id', 'patient_id']);
        });
    }
};