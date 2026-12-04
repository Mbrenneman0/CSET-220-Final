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
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->foreignId('morning_med')->nullable()->change();
            $table->foreignId('afternoon_med')->nullable()->change();
            $table->foreignId('night_med')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->foreignId('morning_med')->nullable(false)->change();
            $table->foreignId('afternoon_med')->nullable(false)->change();
            $table->foreignId('night_med')->nullable(false)->change();
        });
    }
};
