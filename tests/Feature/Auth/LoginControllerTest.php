<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_without_a_complete_profile_is_redirected_to_profile_setup(): void
    {
        $student = User::factory()->create([
            'role' => 'siswa',
            'nis' => null,
            'class_name' => null,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $student->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('siswa.profile.edit'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_teacher_without_a_salutation_is_redirected_to_profile_setup(): void
    {
        $teacher = User::factory()->create([
            'role' => 'guru',
            'salutation' => null,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $teacher->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('guru.profile.edit'));
        $this->assertAuthenticatedAs($teacher);
    }

    public function test_student_with_a_complete_profile_is_redirected_to_the_dashboard(): void
    {
        $student = User::factory()->create([
            'role' => 'siswa',
            'nis' => '987654',
            'class_name' => 'XI IPA 1',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $student->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('siswa.dashboard'));
        $this->assertAuthenticatedAs($student);
    }
}
