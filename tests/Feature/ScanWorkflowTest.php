<?php

namespace Tests\Feature;

use App\Models\Finding;
use App\Models\Scan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Automated checks for uploads, scans, findings, history and the dashboard.
 * Run them with:  php artisan test
 */
class ScanWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private const VULNERABLE_PHP = "<?php\n\$id = \$_GET['id'];\necho \$_GET['name'];\neval(\$id);\n";

    protected function setUp(): void
    {
        parent::setUp();

        // Use a throwaway storage folder so tests never touch real files.
        Storage::fake('local');

        // These tests check the workflow, not detection, so they use the
        // predictable placeholder instead of running Semgrep.
        $this->app->bind(\App\Contracts\Analyzer::class, \App\Services\PlaceholderAnalyzer::class);
    }

    private function phpFile(string $name = 'login.php', string $content = self::VULNERABLE_PHP): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $content);
    }

    /** Create a finished scan with one finding, owned by the given user. */
    private function scanWithFinding(User $user): Finding
    {
        $scan = $user->scans()->create(['status' => 'completed']);
        $file = $scan->scanFiles()->create([
            'original_filename' => 'a.php',
            'storage_path' => 'scans/'.$scan->id.'/a.txt',
            'file_size' => 10,
        ]);

        return $file->findings()->create([
            'rule_id' => 'PHP-EVAL',
            'title' => 'Use of eval()',
            'severity' => 'high',
            'line_number' => 3,
            'description' => 'Test finding',
            'status' => 'open',
        ]);
    }

    public function test_guests_cannot_reach_the_scan_pages(): void
    {
        $this->get('/dashboard')->assertRedirect();
        $this->get('/scans')->assertRedirect();
        $this->post('/scans')->assertRedirect();
        $this->get('/findings')->assertRedirect();
    }

    public function test_a_user_can_upload_a_php_file_and_get_findings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/scans', ['files' => [$this->phpFile()]]);

        $scan = Scan::first();
        $response->assertRedirect(route('scans.show', $scan));

        $this->assertSame('completed', $scan->status);
        $this->assertSame($user->id, $scan->user_id);
        $this->assertNotNull($scan->started_at);
        $this->assertNotNull($scan->completed_at);

        $file = $scan->scanFiles()->first();
        $this->assertSame('login.php', $file->original_filename);

        // eval() on line 4 and the echo of $_GET on line 3 are both reported.
        $this->assertDatabaseHas('findings', ['rule_id' => 'PHP-EVAL', 'line_number' => 4, 'severity' => 'high', 'status' => 'open']);
        $this->assertDatabaseHas('findings', ['rule_id' => 'PHP-XSS', 'line_number' => 3]);

        $this->actingAs($user)->get(route('scans.show', $scan))
            ->assertOk()
            ->assertSee('login.php')
            ->assertSee('Use of eval()');
    }

    public function test_uploaded_files_are_stored_privately_under_a_random_txt_name(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/scans', ['files' => [$this->phpFile('shell.php')]]);

        $path = Scan::first()->scanFiles()->first()->storage_path;

        Storage::disk('local')->assertExists($path);
        $this->assertStringEndsWith('.txt', $path);
        $this->assertStringNotContainsString('shell', $path);
        $this->assertStringNotContainsString('.php', $path);
    }

    public function test_a_dangerous_file_name_is_cleaned_before_it_is_saved(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/scans', ['files' => [$this->phpFile('<b>bad name</b>.php')]]);

        $name = Scan::first()->scanFiles()->first()->original_filename;

        $this->assertStringNotContainsString('<', $name);
        $this->assertStringNotContainsString('/', $name);
    }

    public function test_files_that_are_not_php_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/scans', ['files' => [UploadedFile::fake()->createWithContent('notes.txt', 'hello')]])
            ->assertSessionHasErrors('files.0');

        $this->actingAs($user)
            ->post('/scans', ['files' => [UploadedFile::fake()->image('photo.jpg')]])
            ->assertSessionHasErrors('files.0');

        $this->assertSame(0, Scan::count());
    }

    public function test_a_php_named_file_without_php_code_is_rejected(): void
    {
        $user = User::factory()->create();

        // Named .php but contains no PHP at all.
        $this->actingAs($user)
            ->post('/scans', ['files' => [$this->phpFile('fake.php', 'just some text')]])
            ->assertSessionHasErrors('files.0');

        // Named .php but contains binary data.
        $this->actingAs($user)
            ->post('/scans', ['files' => [$this->phpFile('binary.php', "<?php\0\0\0")]])
            ->assertSessionHasErrors('files.0');

        $this->assertSame(0, Scan::count());
    }

    public function test_files_over_the_size_limit_are_rejected(): void
    {
        $user = User::factory()->create();

        $big = $this->phpFile('big.php', "<?php\n".str_repeat('// padding line'."\n", 80000));

        $this->actingAs($user)
            ->post('/scans', ['files' => [$big]])
            ->assertSessionHasErrors('files.0');
    }

    public function test_an_upload_with_no_files_or_too_many_files_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/scans', [])->assertSessionHasErrors('files');

        $tooMany = array_map(fn ($i) => $this->phpFile("f{$i}.php"), range(1, 11));

        $this->actingAs($user)->post('/scans', ['files' => $tooMany])->assertSessionHasErrors('files');
    }

    public function test_users_cannot_see_or_delete_each_others_scans(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $finding = $this->scanWithFinding($owner);
        $scan = $finding->scanFile->scan;

        $this->actingAs($stranger)->get(route('scans.show', $scan))->assertNotFound();
        $this->actingAs($stranger)->delete(route('scans.destroy', $scan))->assertNotFound();
        $this->actingAs($stranger)->patch(route('findings.update', $finding), ['status' => 'fixed'])->assertNotFound();

        $this->assertDatabaseHas('scans', ['id' => $scan->id]);
        $this->assertSame('open', $finding->fresh()->status);
    }

    public function test_scan_history_and_findings_only_list_the_users_own_records(): void
    {
        $me = User::factory()->create();
        $other = User::factory()->create();
        $mine = $this->scanWithFinding($me);
        $theirs = $this->scanWithFinding($other);
        $theirs->update(['title' => 'Someone elses finding']);

        $this->actingAs($me)->get('/scans')
            ->assertOk()
            ->assertSee('Scan #'.$mine->scanFile->scan_id)
            ->assertDontSee('Scan #'.$theirs->scanFile->scan_id);

        $this->actingAs($me)->get('/findings')
            ->assertOk()
            ->assertSee('Use of eval()')
            ->assertDontSee('Someone elses finding');
    }

    public function test_findings_can_be_filtered(): void
    {
        $user = User::factory()->create();
        $finding = $this->scanWithFinding($user);

        $this->actingAs($user)->get('/findings?severity=high&status=open')->assertOk()->assertSee($finding->title);
        $this->actingAs($user)->get('/findings?severity=low')->assertOk()->assertDontSee($finding->title);
        $this->actingAs($user)->get('/findings?severity=nonsense')->assertSessionHasErrors('severity');
    }

    public function test_changing_a_finding_status_is_recorded_in_history(): void
    {
        $user = User::factory()->create();
        $finding = $this->scanWithFinding($user);

        $this->actingAs($user)
            ->patch(route('findings.update', $finding), ['status' => 'fixed'])
            ->assertRedirect();

        $this->assertSame('fixed', $finding->fresh()->status);
        $this->assertDatabaseHas('finding_history', [
            'finding_id' => $finding->id,
            'user_id' => $user->id,
            'old_status' => 'open',
            'new_status' => 'fixed',
        ]);

        // Saving the same status again adds no extra history row.
        $this->actingAs($user)->patch(route('findings.update', $finding), ['status' => 'fixed']);
        $this->assertDatabaseCount('finding_history', 1);
    }

    public function test_an_invalid_finding_status_is_rejected(): void
    {
        $user = User::factory()->create();
        $finding = $this->scanWithFinding($user);

        $this->actingAs($user)
            ->patch(route('findings.update', $finding), ['status' => 'hacked'])
            ->assertSessionHasErrors('status');

        $this->assertSame('open', $finding->fresh()->status);
    }

    public function test_deleting_a_scan_removes_its_files_and_findings(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/scans', ['files' => [$this->phpFile()]]);

        $scan = Scan::first();
        $path = $scan->scanFiles()->first()->storage_path;

        $this->actingAs($user)->delete(route('scans.destroy', $scan))->assertRedirect(route('scans.index'));

        $this->assertDatabaseCount('scans', 0);
        $this->assertDatabaseCount('scan_files', 0);
        $this->assertDatabaseCount('findings', 0);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_the_dashboard_shows_the_users_numbers(): void
    {
        $user = User::factory()->create();
        $this->scanWithFinding($user);
        $this->scanWithFinding($user)->update(['status' => 'fixed']);
        $this->scanWithFinding(User::factory()->create()); // someone else's, must not count

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('totalScans', 2)
            ->assertViewHas('totalFindings', 2)
            ->assertViewHas('openFindings', 1)
            ->assertViewHas('openBySeverity', fn ($counts) => $counts['high'] == 1);
    }

    public function test_a_scan_is_marked_failed_when_the_analyzer_breaks(): void
    {
        $this->app->bind(\App\Contracts\Analyzer::class, fn () => new class implements \App\Contracts\Analyzer
        {
            public function analyze(string $code, string $filename): array
            {
                throw new \RuntimeException('Analyzer crashed at /secret/server/path');
            }
        });

        $user = User::factory()->create();
        $this->actingAs($user)->post('/scans', ['files' => [$this->phpFile()]]);

        $scan = Scan::first();
        $this->assertSame('failed', $scan->status);
        $this->assertStringNotContainsString('/secret', $scan->error_message);
    }

    /** Make the analyzer crash, to imitate Semgrep breaking. */
    private function breakTheAnalyzer(): void
    {
        $this->app->bind(\App\Contracts\Analyzer::class, fn () => new class implements \App\Contracts\Analyzer
        {
            public function analyze(string $code, string $filename): array
            {
                throw new \RuntimeException('Semgrep is not installed');
            }
        });
    }

    public function test_a_failed_scan_is_never_reported_as_finished_or_clean(): void
    {
        $this->breakTheAnalyzer();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/scans', ['files' => [$this->phpFile()]]);

        $scan = Scan::first();
        $response->assertRedirect(route('scans.show', $scan));
        $response->assertSessionMissing('status');

        $this->actingAs($user)->get(route('scans.show', $scan))
            ->assertOk()
            ->assertSee('The scan could not be completed')
            ->assertSee('do not treat this code as safe')
            ->assertSee('This file was not fully scanned')
            ->assertDontSee('No problems found')
            ->assertDontSee('Scan finished');
    }

    public function test_a_completed_scan_reports_how_many_problems_were_found(): void
    {
        $user = User::factory()->create();

        // The placeholder finds 2 problems in VULNERABLE_PHP (lines 3 and 4).
        $this->actingAs($user)->post('/scans', ['files' => [$this->phpFile()]])
            ->assertSessionHas('status', 'Scan finished. 2 problems were found.');

        $this->actingAs($user)->post('/scans', ['files' => [$this->phpFile('safe.php', "<?php\necho 'hello';\n")]])
            ->assertSessionHas('status', 'Scan finished. No problems were found.');

        $this->actingAs($user)->get(route('scans.show', Scan::latest('id')->first()))
            ->assertSee('No problems found in this file');
    }

    public function test_history_and_dashboard_do_not_show_zero_findings_for_a_failed_scan(): void
    {
        $user = User::factory()->create();
        $user->scans()->create(['status' => 'failed', 'error_message' => 'The scan could not be completed.']);

        foreach (['/scans', '/dashboard'] as $page) {
            $html = $this->actingAs($user)->get($page)->assertOk()->assertSee('Failed')->getContent();
            $this->assertMatchesRegularExpression('#Failed</span></td>|<td>-</td>#', $html);
            $this->assertStringContainsString('<td>-</td>', $html);
        }
    }

    public function test_semgrep_is_given_a_path_so_it_can_run_under_a_web_server(): void
    {
        \Illuminate\Support\Facades\Process::fake([
            '*' => \Illuminate\Support\Facades\Process::result('{"results":[],"errors":[]}'),
        ]);

        (new \App\Services\SemgrepAnalyzer(workDir: sys_get_temp_dir().'/securescope-path-test'))
            ->analyze("<?php\necho 1;\n", 'a.php');

        \Illuminate\Support\Facades\Process::assertRan(
            fn ($process) => ! empty($process->environment['PATH'])
        );
    }
}
