<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_the_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertViewIs('auth.login')
            ->assertSee(route('login.process'), false);
    }

    public function test_login_form_uses_https_when_the_app_is_configured_for_https(): void
    {
        $this->withServerVariables([
            'HTTPS' => 'off',
            'SERVER_PORT' => 80,
        ])->get('/login')
            ->assertOk()
            ->assertSee('action="https://bimbelnazwa.my.id/login"', false);
    }

    public function test_valid_credentials_authenticate_the_user(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.process'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard')
            ->assertSessionHas('success', 'Login berhasil!');

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_return_to_login_with_an_error(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))->post(route('login.process'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
