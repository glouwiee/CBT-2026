<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_schedules', function (Blueprint $table) {
            $table->dropForeign(['level_id']);
        });

        Schema::table('exam_schedules', function (Blueprint $table) {
            $table->dropUnique(['level_id']);
        });

        Schema::table('exam_schedules', function (Blueprint $table) {
            $table->foreign('level_id')
                ->references('id')
                ->on('language_levels');
        });
    }

    public function down(): void
    {
        Schema::table('exam_schedules', function (Blueprint $table) {
            $table->dropForeign(['level_id']);
        });

        Schema::table('exam_schedules', function (Blueprint $table) {
            $table->unique('level_id');
        });

        Schema::table('exam_schedules', function (Blueprint $table) {
            $table->foreign('level_id')
                ->references('id')
                ->on('language_levels');
        });
    }
};