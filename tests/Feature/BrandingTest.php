<?php

namespace Tests\Feature;

use App\Models\HomepageContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_branding_requires_sign_in(): void
    {
        $this->get('/branding')->assertRedirect('/login');
        $this->put('/branding')->assertRedirect('/login');
    }

    public function test_home_navbar_uses_system_logo_without_a_letter_placeholder(): void
    {
        $response = $this->get('/')->assertOk();
        preg_match('/<a class="logo-site".*?<\/a>/s', $response->getContent(), $matches);
        $this->assertStringContainsString('images/favicon.svg', $matches[0]);
        $this->assertStringContainsString('scope-navbar-logo', $matches[0]);
        $this->assertStringNotContainsString('scope-brand-mark', $matches[0]);
        $this->assertStringContainsString('<span>SecureScope</span>', $matches[0]);
    }

    public function test_upload_replace_and_remove_logo_across_surfaces(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->administrator()->create());
        $this->get('/branding')->assertOk()->assertSee('Save logo');
        $this->from('/branding')->put('/branding', ['logo' => UploadedFile::fake()->image('brand.png', 300, 100)])
            ->assertRedirect('/branding')->assertSessionHas('status');
        $first = HomepageContent::first()->logo_path;
        Storage::disk('public')->assertExists($first);
        $icon = HomepageContent::faviconPath($first);
        Storage::disk('public')->assertExists($icon);
        $dimensions = getimagesizefromstring(Storage::disk('public')->get($icon));
        $this->assertSame([64, 64], [$dimensions[0], $dimensions[1]]);
        $faviconUrl = asset('storage/'.$icon);
        $url = asset('storage/'.$first);
        $this->get('/')->assertOk()->assertSee($url)->assertSee($faviconUrl);
        $this->get('/homepage-content')->assertOk()->assertSee($url)->assertSee($faviconUrl);
        $this->get('/branding')->assertOk()->assertSee($url)->assertSee('Remove current logo');
        auth()->logout();
        $this->get('/login')->assertOk()->assertSee($url)->assertSee($faviconUrl);
        $this->get('http://127.0.0.1:8000/')->assertOk()
            ->assertSee('class="scope-navbar-logo"', false)
            ->assertSee('http://127.0.0.1:8000/storage/'.$first, false)
            ->assertSee('alt=""><span>SecureScope</span>', false);
        $this->actingAs(User::query()->where('role', User::ROLE_ADMIN)->firstOrFail());
        $this->put('/branding', ['logo' => UploadedFile::fake()->image('replacement.png')])->assertSessionHasNoErrors();
        $second = HomepageContent::first()->logo_path;
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertMissing($icon);
        Storage::disk('public')->assertExists($second);
        $this->put('/branding', ['remove_logo' => '1'])->assertSessionHasNoErrors();
        $this->assertNull(HomepageContent::first()->logo_path);
        Storage::disk('public')->assertMissing($second);
        Storage::disk('public')->assertMissing(HomepageContent::faviconPath($second));
        $this->get('/')->assertOk()->assertDontSee($url);
    }

    public function test_invalid_logos_do_not_replace_published_logo(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->administrator()->create());
        $this->put('/branding', ['logo' => UploadedFile::fake()->image('brand.png')]);
        $path = HomepageContent::first()->logo_path;
        foreach ([
            UploadedFile::fake()->create('script.php', 1, 'text/x-php'),
            UploadedFile::fake()->create('logo.svg', 1, 'image/svg+xml'),
            UploadedFile::fake()->image('large.png')->size(2049),
            UploadedFile::fake()->image('wide.png', 4097, 20),
        ] as $file) {
            $this->put('/branding', ['logo' => $file])->assertSessionHasErrors('logo');
            $this->assertSame($path, HomepageContent::first()->logo_path);
        }
        Storage::disk('public')->assertExists($path);
    }
}
