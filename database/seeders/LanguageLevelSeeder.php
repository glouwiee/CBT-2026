<?php

namespace Database\Seeders;

use App\Models\LanguageLevel;
use Illuminate\Database\Seeder;

class LanguageLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            'A1',
            'A2',
            'B1',
            'B2',
        ];

        foreach ($levels as $level) {
            LanguageLevel::firstOrCreate(
                ['level_name' => $level],
                ['description' => 'Level Bahasa Jerman ' . $level]
            );
        }
    }
}