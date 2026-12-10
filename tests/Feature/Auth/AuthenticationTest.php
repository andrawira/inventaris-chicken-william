<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Username')
            ->assertSee('Kata sandi')
            ->assertSee('Kembali ke Halaman Utama')
            ->assertSee('href="'.url('/').'"', false)
            ->assertSee(asset('images/chicken-william-logo.jpg'), false);
    }

    public function test_users_can_authenticate_using_their_username(): void
    {
        $user = User::factory()->create(['username' => 'kasir']);

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_users_cannot_authenticate_with_an_invalid_password(): void
    {
        User::factory()->create(['username' => 'kasir']);

        $this->from('/login')->post('/login', [
            'username' => 'kasir',
            'password' => 'kata-sandi-salah',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_registration_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
