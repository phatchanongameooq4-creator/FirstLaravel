<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_from_the_profile(): void
    {
        $this->get(route('profile'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_update_a_profile(): void
    {
        $this->put(route('profile.update'), [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
        ])->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_their_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
        ]);

        $this->actingAs($user)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('Ada Lovelace')
            ->assertSee('ada@example.test');
    }

    public function test_user_can_update_profile_without_changing_protected_attributes(): void
    {
        $user = User::factory()->create([
            'password' => 'original-password',
        ]);
        $originalVerificationTime = $user->email_verified_at->toISOString();

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Ada Byron',
                'email' => 'ada.byron@example.test',
                'password' => 'attacker-controlled-password',
                'email_verified_at' => null,
            ])
            ->assertRedirect(route('profile'));

        $user->refresh();

        $this->assertSame('Ada Byron', $user->name);
        $this->assertSame('ada.byron@example.test', $user->email);
        $this->assertSame($originalVerificationTime, $user->email_verified_at?->toISOString());
        $this->assertTrue(Hash::check('original-password', $user->password));
    }

    public function test_profile_update_rejects_an_email_owned_by_another_user(): void
    {
        $user = User::factory()->create(['email' => 'ada@example.test']);
        User::factory()->create(['email' => 'grace@example.test']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Ada Lovelace',
                'email' => 'grace@example.test',
            ])
            ->assertInvalid([
                'email' => 'The email has already been taken.',
            ]);

        $this->assertSame('ada@example.test', $user->fresh()->email);
    }

    public function test_profile_escapes_user_supplied_names(): void
    {
        $user = User::factory()->create([
            'name' => '<script>alert(1)</script>',
        ]);

        $this->actingAs($user)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_profile_update_rejects_missing_required_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.update'), [])
            ->assertInvalid([
                'name' => 'The name field is required.',
                'email' => 'The email field is required.',
            ]);
    }
}
