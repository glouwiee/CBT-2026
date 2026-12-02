<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'frau@deutschclass.com'],
            [
                'name' => 'Frau',
                'password' => Hash::make('frau12345'),
                'role' => 'guru',
            ]
        );
    }
}
