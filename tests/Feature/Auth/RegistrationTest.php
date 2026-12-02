<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_registration_creates_a_student_and_ignores_submitted_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ayu Pratama',
            'email' => 'ayu@example.com',
            'nis' => '123456',
            'class_name' => 'XI TEK 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'guru',
        ]);

        $response->assertRedirect(route('siswa.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'ayu@example.com',
            'nis' => '123456',
            'class_name' => 'XI TEK 1',
            'role' => 'siswa',
        ]);
    }

    public function test_student_registration_requires_nis_and_class(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Ayu Pratama',
            'email' => 'ayu@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors(['nis', 'class_name']);
        $this->assertDatabaseMissing('users', ['email' => 'ayu@example.com']);
    }

    public function test_student_registration_rejects_an_existing_nis(): void
    {
        User::factory()->create(['nis' => '123456']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Ayu Pratama',
            'email' => 'ayu@example.com',
            'nis' => '123456',
            'class_name' => 'XI TEK 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors('nis');
        $this->assertDatabaseMissing('users', ['email' => 'ayu@example.com']);
    }
}
