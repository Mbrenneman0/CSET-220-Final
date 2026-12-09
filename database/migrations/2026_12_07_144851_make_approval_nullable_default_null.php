<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_approved')
                ->nullable()
                ->default(null)
                ->change();
        });

        DB::table('users')
            ->where('is_approved', false)
            ->update(['is_approved' => null]);
    }

    public function down(): void
    {
        DB::table('users')
            ->whereNull('is_approved')
            ->update(['is_approved' => false]);

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_approved')
                ->nullable(false)
                ->default(false)
                ->change();
        });
    }
};