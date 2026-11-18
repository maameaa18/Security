<?php

namespace Tests\Feature;

use App\Models\Scan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_account_pages_render_and_protected_pages_require_login(): void
    {
        $this->get('/login')->assertOk()->assertSee('Welcome back');
        $this->get('/register')->assertOk()->assertSee('Create your account');
        foreach (['/dashboard', '/profile', '/admin/users'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_registration_hashes_password_and_ignores_privileged_fields(): void
    {
        $this->post('/register', [
            'name' => 'Victoria', 'email' => 'Victoria@example.com',
            'password' => 'A-long-passphrase-1', 'password_confirmation' => 'A-long-passphrase-1',
            'role' => 'admin', 'is_active' => false,
        ])->assertRedirect('/dashboard');
        $user = User::firstOrFail();
        $this->assertSame('victoria@example.com', $user->email);
        $this->assertSame('user', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('A-long-passphrase-1', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('security_events', ['user_id' => $user->id, 'event_type' => 'registered']);
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_passwords(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);
        $this->post('/register', [
            'name' => 'New user', 'email' => 'EXISTING@example.com',
            'password' => 'A-long-passphrase-1', 'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'password']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_accepts_valid_credentials_and_logout_removes_access(): void
    {
        $user = User::factory()->create(['password' => 'A-long-passphrase-1']);
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'A-long-passphrase-1'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();
        $this->get('/profile')->assertOk();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        $this->freezeTime();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'blocked@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => 'blocked@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => 'Too many login attempts. Try again in 60 seconds.']);
        $this->assertDatabaseCount('security_events', 5);
    }

    public function test_inactive_accounts_cannot_login_or_keep_access(): void
    {
        $user = User::factory()->create(['is_active' => false, 'password' => 'A-long-passphrase-1']);
        $this->post('/login', ['email' => $user->email, 'password' => 'A-long-passphrase-1'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->actingAs($user)->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_profile_only_updates_allowed_details(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->patch('/profile', ['name' => 'Updated', 'role' => 'admin', 'email' => 'other@example.com'])->assertRedirect();
        $user->refresh();
        $this->assertSame('Updated', $user->name);
        $this->assertSame('user', $user->role);
        $this->assertNotSame('other@example.com', $user->email);
    }

    public function test_password_change_requires_current_password_then_signs_out(): void
    {
        $user = User::factory()->create(['password' => 'Original-passphrase-1']);
        $this->actingAs($user)->put('/password', [
            'current_password' => 'wrong', 'password' => 'Replacement-passphrase-2', 'password_confirmation' => 'Replacement-passphrase-2',
        ])->assertSessionHasErrors('current_password');
        $this->put('/password', [
            'current_password' => 'Original-passphrase-1', 'password' => 'Replacement-passphrase-2', 'password_confirmation' => 'Replacement-passphrase-2',
        ])->assertRedirect('/login');
        $this->assertGuest();
        $this->assertTrue(Hash::check('Replacement-passphrase-2', $user->fresh()->password));
        $this->post('/login', ['email' => $user->email, 'password' => 'Original-passphrase-1'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $user->email, 'password' => 'Replacement-passphrase-2'])->assertRedirect('/dashboard');
    }

    public function test_regular_users_cannot_list_or_modify_accounts(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->patch('/admin/users/'.$target->id, ['is_active' => false])->assertForbidden();
        $this->assertTrue($target->fresh()->is_active);
    }

    public function test_admin_can_deactivate_and_reactivate_users_but_not_admins(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create();
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($target->email);
        $this->patch('/admin/users/'.$target->id, ['is_active' => false])->assertRedirect();
        $this->assertFalse($target->fresh()->is_active);
        $this->patch('/admin/users/'.$target->id, ['is_active' => true])->assertRedirect();
        $this->assertTrue($target->fresh()->is_active);
        $this->patch('/admin/users/'.$admin->id, ['is_active' => false])->assertForbidden();
    }

    public function test_only_scan_owner_can_open_scan(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $scan = Scan::create(['user_id' => $owner->id]);
        $this->actingAs($owner)->get('/scans/'.$scan->id)->assertOk();
        $this->actingAs($other)->get('/scans/'.$scan->id)->assertNotFound();
        $this->get('/scans/999999')->assertNotFound();
    }

    public function test_database_sessions_are_removed_when_account_is_deactivated(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create();
        DB::table('sessions')->insert([
            'id' => 'target-session', 'user_id' => $target->id,
            'payload' => base64_encode(serialize([])), 'last_activity' => time(),
        ]);
        config(['session.driver' => 'database']);
        $this->actingAs($admin)->patch('/admin/users/'.$target->id, ['is_active' => false])->assertRedirect();
        $this->assertDatabaseMissing('sessions', ['id' => 'target-session']);
    }

    public function test_existing_active_user_can_be_promoted_from_console(): void
    {
        $user = User::factory()->create();
        $this->artisan('securescope:promote-user', ['email' => $user->email])->assertSuccessful();
        $this->assertSame('admin', $user->fresh()->role);
        $this->artisan('securescope:promote-user', ['email' => 'missing@example.com'])->assertFailed();
    }

    public function test_shared_dashboard_has_account_and_scan_navigation(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/dashboard')->assertOk()
            ->assertSee('Total scans')->assertSee('My profile')->assertSee('Sign out')
            ->assertSee(route('scans.create'))->assertDontSee(route('admin.users.index'));

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee(route('admin.users.index'));
    }

    public function test_inactive_accounts_cannot_access_shared_scan_and_finding_routes(): void
    {
        $user = User::factory()->create(['is_active' => false]);
        foreach (['/scans', '/scans/create', '/findings'] as $url) {
            $this->actingAs($user)->get($url)->assertRedirect('/login');
            $this->assertGuest();
        }
        $this->actingAs($user)->post('/scans', [])->assertRedirect('/login');
        $this->assertDatabaseCount('scans', 0);
    }
}
