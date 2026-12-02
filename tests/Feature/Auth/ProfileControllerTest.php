<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_profile_form_shows_the_required_profile_fields(): void
    {
        $student = User::factory()->create([
            'role' => 'siswa',
            'nis' => null,
            'class_name' => null,
        ]);

        $this->actingAs($student)
            ->get(route('siswa.profile.edit'))
            ->assertOk()
            ->assertSee('NIS')
            ->assertSee('Kelas');
    }

    public function test_teacher_profile_form_shows_herr_and_frau_options(): void
    {
        $teacher = User::factory()->create([
            'role' => 'guru',
            'salutation' => null,
        ]);

        $this->actingAs($teacher)
            ->get(route('guru.profile.edit'))
            ->assertOk()
            ->assertSee('Herr')
            ->assertSee('Frau');
    }

    public function test_student_can_save_their_profile(): void
    {
        $student = User::factory()->create([
            'role' => 'siswa',
            'nis' => null,
            'class_name' => null,
        ]);

        $response = $this->actingAs($student)->put(route('siswa.profile.update'), [
            'name' => 'Ayu Pratama',
            'nis' => '123456',
            'class_name' => 'XI TEK 1',
        ]);

        $response->assertRedirect(route('siswa.dashboard'));
        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'name' => 'Ayu Pratama',
            'nis' => '123456',
            'class_name' => 'XI TEK 1',
            'role' => 'siswa',
        ]);
    }

    public function test_teacher_can_save_their_name_and_salutation(): void
    {
        $teacher = User::factory()->create([
            'role' => 'guru',
            'salutation' => null,
        ]);

        $response = $this->from(route('guru.profile.edit'))
            ->actingAs($teacher)
            ->put(route('guru.profile.update'), [
                'name' => 'Anna Becker',
                'salutation' => 'Frau',
            ]);

        $response->assertRedirect(route('guru.dashboard'));
        $this->assertDatabaseHas('users', [
            'id' => $teacher->id,
            'name' => 'Anna Becker',
            'salutation' => 'Frau',
            'role' => 'guru',
        ]);
    }

    public function test_teacher_profile_rejects_an_invalid_salutation(): void
    {
        $teacher = User::factory()->create([
            'role' => 'guru',
            'salutation' => null,
        ]);

        $response = $this->from(route('guru.profile.edit'))
            ->actingAs($teacher)
            ->put(route('guru.profile.update'), [
                'name' => 'Anna Becker',
                'salutation' => 'Lehrkraft',
            ]);

        $response->assertRedirect(route('guru.profile.edit'))
            ->assertSessionHasErrors('salutation');
        $this->assertDatabaseHas('users', [
            'id' => $teacher->id,
            'name' => $teacher->name,
            'salutation' => null,
        ]);
    }

    public function test_student_cannot_access_the_teacher_dashboard(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($student)
            ->get(route('guru.dashboard'))
            ->assertForbidden();
    }
}
