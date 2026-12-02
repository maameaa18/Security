<?php

namespace Tests\Feature;

use App\Models\HomepageContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LoginAppearanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_uses_onjecasa_layout_and_default_image(): void
    {
        $this->get('/login')->assertOk()->assertSee('auth-layout')
            ->assertSee('auth-splash')->assertSee('onj-login/style.css')
            ->assertSee('images/security-workspace.jpg')
            ->assertSee('Show password')->assertSee('Create an account');
        $this->put('/branding/login-image')->assertRedirect('/login');
    }

    public function test_login_image_can_be_uploaded_replaced_and_removed_independently_of_logo(): void
    {
        Storage::fake('public');
        $content = HomepageContent::create(['id' => 1, 'logo_path' => 'branding/existing.png']);
        $user = User::factory()->administrator()->create();
        $this->actingAs($user)->put('/branding/login-image', [
            'login_image' => UploadedFile::fake()->image('login.jpg', 1600, 1200),
        ])->assertRedirect(route('branding.edit').'#login-appearance')->assertSessionHasNoErrors();
        $first = $content->fresh()->login_image_path;
        Storage::disk('public')->assertExists($first);
        $this->get('/branding')->assertOk()->assertSee('Login appearance')->assertSee(asset('storage/'.$first));
        auth()->logout();
        $this->get('/login')->assertOk()->assertSee(asset('storage/'.$first))->assertSee(asset('storage/branding/existing.png'));
        $this->actingAs($user)->put('/branding/login-image', ['login_image' => UploadedFile::fake()->image('replacement.png')])->assertSessionHasNoErrors();
        $second = $content->fresh()->login_image_path;
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);
        $this->put('/branding/login-image', ['remove_login_image' => '1'])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($second);
        $this->assertNull($content->fresh()->login_image_path);
        $this->assertSame('branding/existing.png', $content->fresh()->logo_path);
    }

    public function test_invalid_image_does_not_replace_current_login_photo(): void
    {
        Storage::fake('public');
        $content = HomepageContent::create(['id' => 1, 'login_image_path' => 'login-images/current.jpg']);
        $this->actingAs(User::factory()->administrator()->create());
        foreach ([
            UploadedFile::fake()->create('bad.svg', 1, 'image/svg+xml'),
            UploadedFile::fake()->image('large.jpg')->size(5121),
        ] as $file) {
            $this->put('/branding/login-image', ['login_image' => $file])->assertSessionHasErrors('login_image');
            $this->assertSame('login-images/current.jpg', $content->fresh()->login_image_path);
        }
    }
}
