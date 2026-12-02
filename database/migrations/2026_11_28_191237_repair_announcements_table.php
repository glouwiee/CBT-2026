<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('announcements')) {
            Schema::create('announcements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
                $table->string('title');
                $table->text('content');
                $table->date('announcement_date');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel untuk menjaga data pengumuman.
    }
};