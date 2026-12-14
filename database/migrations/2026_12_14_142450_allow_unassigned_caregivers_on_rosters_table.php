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
        Schema::table('rosters', function (Blueprint $table) {
            $table->foreignId('caregiver_1')->nullable()->change();
            $table->foreignId('caregiver_2')->nullable()->change();
            $table->foreignId('caregiver_3')->nullable()->change();
            $table->foreignId('caregiver_4')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rosters', function (Blueprint $table) {
            $table->foreignId('caregiver_1')->nullable(false)->change();
            $table->foreignId('caregiver_2')->nullable(false)->change();
            $table->foreignId('caregiver_3')->nullable(false)->change();
            $table->foreignId('caregiver_4')->nullable(false)->change();
        });
    }
};
