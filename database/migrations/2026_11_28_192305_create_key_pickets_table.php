<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('key_pickets', function (Blueprint $table) {
            $table->id();
            $table->date('picket_date');

            $table->foreignId('student_1_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('student_2_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('key_pickets');
    }
};