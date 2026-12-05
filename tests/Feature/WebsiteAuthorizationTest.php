<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_existing_account_can_be_promoted_from_the_console(): void
    {
        $user = User::factory()->create();

        $this->artisan('users:make-admin', ['email' => $user->email])->assertSuccessful();

        $this->assertTrue($user->fresh()->isAdministrator());
        $this->actingAs($user->fresh())->get(route('homepage.edit'))->assertOk();
        $this->get(route('branding.edit'))->assertOk();
    }

    public function test_regular_users_cannot_access_website_editors_or_submit_changes(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('homepage.edit'))->assertForbidden();
        $this->put(route('homepage.update'))->assertForbidden();
        $this->get(route('branding.edit'))->assertForbidden();
        $this->put(route('branding.update'))->assertForbidden();
        $this->put(route('branding.login-image.update'))->assertForbidden();

        $this->get(route('dashboard'))->assertOk()
            ->assertDontSee(route('homepage.edit'))
            ->assertDontSee(route('branding.edit'));
    }

    public function test_public_registration_always_creates_a_regular_user(): void
    {
        $this->post(route('register'), [
            'name' => 'New user',
            'email' => 'new-user@example.com',
            'password' => 'ExamplePassword123',
            'password_confirmation' => 'ExamplePassword123',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'new-user@example.com',
            'role' => User::ROLE_USER,
        ]);
        $this->get(route('homepage.edit'))->assertForbidden();
    }

    public function test_registration_rejects_an_email_with_a_single_label_domain(): void
    {
        $this->from(route('register'))->post(route('register'), [
            'name' => 'David',
            'email' => 'david@d',
            'password' => 'ExamplePassword123',
            'password_confirmation' => 'ExamplePassword123',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'david@d']);
        $this->assertGuest();
    }
}
