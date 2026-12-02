<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'salutation')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('salutation', 10)->nullable();
            });
        }

        if (!Schema::hasColumn('users', 'profile_completed')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('profile_completed')->default(false);
            });
        }
    }

    public function down(): void
    {
        // Kolom profil dipertahankan agar data tidak hilang.
    }
};