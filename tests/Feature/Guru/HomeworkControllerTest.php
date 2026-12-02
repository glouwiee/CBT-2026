<?php

namespace Tests\Feature\Guru;

use App\Models\Category;
use App\Models\Homework;
use App\Models\LanguageLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeworkControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_see_their_homework_on_the_index_page(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $category = Category::create(['name' => 'Grammatik']);
        $level = LanguageLevel::create(['level_name' => 'A1']);

        Homework::create([
            'teacher_id' => $teacher->id,
            'category_id' => $category->id,
            'level_id' => $level->id,
            'title' => 'Konjugasi kata kerja',
            'instructions' => 'Lengkapi latihan berikut.',
            'assigned_at' => '2026-11-28',
            'deadline' => '2026-12-01 10:00:00',
        ]);

        $response = $this->actingAs($teacher)
            ->get(route('guru.homeworks.index'));

        $response->assertOk()
            ->assertSee('Konjugasi kata kerja');
    }
}
