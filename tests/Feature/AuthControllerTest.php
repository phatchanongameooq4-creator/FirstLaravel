<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_render_the_registration_form(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('สมัครสมาชิก');
    }

    public function test_guest_can_render_the_login_form(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('เข้าสู่ระบบ');
    }

    public function test_valid_registration_creates_a_user_and_authenticates_them(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'password' => 'correct-horse',
            'password_confirmation' => 'correct-horse',
            'email_verified_at' => '2020-01-01 00:00:00',
        ]);

        $response->assertRedirect(route('profile'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'ada@example.test')->firstOrFail();

        $this->assertTrue(Hash::check('correct-horse', $user->password));
        $this->assertNull($user->email_verified_at);
    }

    public function test_registration_rejects_an_existing_email(): void
    {
        User::factory()->create(['email' => 'ada@example.test']);

        $this->post(route('register.store'), [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'password' => 'correct-horse',
            'password_confirmation' => 'correct-horse',
        ])->assertInvalid([
            'email' => 'The email has already been taken.',
        ]);

        $this->assertGuest();
    }

    public function test_registration_rejects_unconfirmed_passwords(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'password' => 'correct-horse',
            'password_confirmation' => 'different-password',
        ])->assertInvalid([
            'password' => 'The password field confirmation does not match.',
        ]);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'ada@example.test']);
    }

    public function test_valid_credentials_authenticate_the_user(): void
    {
        $user = User::factory()->create([
            'email' => 'ada@example.test',
            'password' => 'correct-horse',
        ]);

        $this->post(route('login.store'), [
            'email' => 'ada@example.test',
            'password' => 'correct-horse',
        ])->assertRedirect(route('profile'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_do_not_authenticate_the_user(): void
    {
        User::factory()->create([
            'email' => 'ada@example.test',
            'password' => 'correct-horse',
        ]);

        $this->post(route('login.store'), [
            'email' => 'ada@example.test',
            'password' => 'incorrect-password',
        ])->assertInvalid(['email']);

        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => 'ada@example.test',
                'password' => 'incorrect-password',
            ])->assertInvalid(['email']);
        }

        $this->post(route('login.store'), [
            'email' => 'ada@example.test',
            'password' => 'incorrect-password',
        ])->assertStatus(429);
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
