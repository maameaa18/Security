<?php

namespace Tests\Feature;

use App\Models\HomepageContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class HomepageContentTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        $content = HomepageContent::query()->firstOrCreate(['id' => 1])->refresh();
        $data = [];
        foreach (config('homepage.groups') as $group) {
            foreach ($group['fields'] as $key => $definition) {
                $data[$key] = $content->copy($key);
            }
        }
        return $data;
    }

    public function test_hero_background_upload_replace_and_restore_preserve_other_images(): void
    {
        Storage::fake('public');
        $data = $this->payload();
        $this->actingAs(User::factory()->administrator()->create());
        $this->put('/homepage-content', $data + [
            'hero_background' => UploadedFile::fake()->image('hero.jpg', 1920, 1080),
        ])->assertSessionHasNoErrors();
        $first = HomepageContent::first()->hero_background_path;
        Storage::disk('public')->assertExists($first);
        $this->get('/')->assertOk()->assertSee("background-image:url('".asset('storage/'.$first)."')", false);
        $this->get('/homepage-content')->assertOk()->assertSee('Hero background image')->assertSee('Restore the original hero background');
        $this->put('/homepage-content', $data + [
            'hero_background' => UploadedFile::fake()->image('next.png'),
        ])->assertSessionHasNoErrors();
        $second = HomepageContent::first()->hero_background_path;
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);
        $this->put('/homepage-content', $data)->assertSessionHasNoErrors();
        $this->assertSame($second, HomepageContent::first()->hero_background_path);
        $this->put('/homepage-content', $data + ['remove_hero_background' => '1'])->assertSessionHasNoErrors();
        $this->assertNull(HomepageContent::first()->hero_background_path);
        Storage::disk('public')->assertMissing($second);
        $this->assertSame($data['hero_image'], HomepageContent::first()->hero_image ?? '');
    }

    public function test_invalid_hero_upload_does_not_publish_text_changes(): void
    {
        Storage::fake('public');
        $data = $this->payload();
        $original = HomepageContent::first()->hero_title;
        $data['hero_title'] = 'Should not publish';
        $this->actingAs(User::factory()->administrator()->create())->put('/homepage-content', $data + [
            'hero_background' => UploadedFile::fake()->create('bad.php', 1, 'text/x-php'),
        ])->assertSessionHasErrors('hero_background');
        $this->assertSame($original, HomepageContent::first()->hero_title);
    }

    public function test_first_visit_shows_defaults_and_isolated_template_assets(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('See the risk')
            ->assertSee('A few things to know.')
            ->assertSee('aigocy/assets/fonts/fonts.css')
            ->assertDontSee('css/app.css')
            ->assertDontSee('Trustpilot')
            ->assertDontSee('Aigocy');
    }

    public function test_editor_requires_authentication_and_renders_all_sections(): void
    {
        $this->get('/homepage-content')->assertRedirect('/login');
        $this->put('/homepage-content', [])->assertRedirect('/login');
        $this->actingAs(User::factory()->administrator()->create())->get('/homepage-content')
            ->assertOk()->assertSee('Save changes')->assertSee('section-workflow')
            ->assertSee('section-faqs')->assertSee('homepage-editor-vendor.css')
            ->assertSee('Log out')->assertSee('aria-current="page"', false);
    }

    public function test_editor_saves_all_copy_and_homepage_escapes_content(): void
    {
        $data = $this->payload();
        $data['hero_title'] = 'A clearer release';
        $data['faq_one_answer'] = '<script>alert("unsafe")</script>';
        $data['step_three_title'] = 'Verify the fix';
        $this->actingAs(User::factory()->administrator()->create())->from('/homepage-content')
            ->put('/homepage-content', $data)->assertRedirect('/homepage-content')
            ->assertSessionHas('status');
        $this->get('/')->assertOk()->assertSee('A clearer release')->assertSee('Verify the fix')
            ->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(', false);
        $this->assertSame($data['faq_one_answer'], HomepageContent::first()->sections['faq_one_answer']);
    }

    public function test_invalid_input_preserves_published_copy_and_shows_errors(): void
    {
        $data = $this->payload();
        $original = HomepageContent::first()->hero_title;
        $data['hero_title'] = '';
        $data['hero_image'] = 'javascript:alert(1)';
        $data['faq_one_question'] = str_repeat('x', 161);
        $this->actingAs(User::factory()->administrator()->create())->from('/homepage-content')
            ->put('/homepage-content', $data)->assertSessionHasErrors(['hero_title', 'hero_image', 'faq_one_question']);
        $this->assertSame($original, HomepageContent::first()->hero_title);
        $this->get('/homepage-content')->assertOk()->assertSee('is-invalid')->assertSee('aria-invalid="true"', false);
    }
}
