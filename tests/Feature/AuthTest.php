<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->post('/registro', [
            'name' => 'Nuevo Cliente',
            'email' => 'nuevo@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'nuevo@example.com']);
        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_registration_validates_required_fields(): void
    {
        $response = $this->post('/registro', [
            'name' => '',
            'email' => 'no-es-correo',
            'password' => 'short',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        $user = User::factory()->create();

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'incorrecta',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_cannot_access_profile(): void
    {
        $this->get('/perfil')->assertRedirect(route('login'));
    }

    public function test_profile_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/perfil', [
            'name' => 'Nombre Actualizado',
            'email' => $user->email,
            'phone' => '555-1234',
            'address' => 'Calle Falsa 123',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nombre Actualizado',
            'phone' => '555-1234',
        ]);
    }

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $response = $this->actingAs($user)->put('/perfil/password', [
            'current_password' => 'password123',
            'password' => 'nuevaPassword123',
            'password_confirmation' => 'nuevaPassword123',
        ]);

        $response->assertRedirect();
        $this->assertTrue(Hash::check('nuevaPassword123', $user->fresh()->password));
    }
}
