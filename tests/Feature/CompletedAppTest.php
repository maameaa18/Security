<?php

namespace Tests\Feature;

use App\Contracts\Analyzer;
use App\Jobs\RunScan;
use App\Models\Scan;
use App\Models\User;
use App\Services\PlaceholderAnalyzer;
use App\Services\ScanService;
use App\Services\SemgrepAnalyzer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompletedAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->app->bind(Analyzer::class, PlaceholderAnalyzer::class);
    }

    public function test_registration_login_and_logout_use_real_credentials(): void
    {
        $this->get('/login')->assertOk();
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
        $this->post('/register', [
            'name' => 'Ada', 'email' => 'ADA@example.com',
            'password' => 'SecurePassword123', 'password_confirmation' => 'SecurePassword123',
        ])->assertRedirect('/dashboard');
        $user = User::first();
        $this->assertSame('ada@example.com', $user->email);
        $this->assertTrue(Hash::check('SecurePassword123', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk()->assertSee('Ada')->assertDontSee('Araba');
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'SecurePassword123'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('security_events', ['user_id' => $user->id, 'event_type' => 'Signed in']);
    }

    public function test_registration_rejects_weak_passwords_and_duplicate_emails(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);
        $this->post('/register', ['name' => 'Ada', 'email' => 'ADA@example.com', 'password' => 'short', 'password_confirmation' => 'short'])
            ->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }
 public function test_registration_rejects_invalid_email_formats(): void
{
    $invalidEmails = [
        'hello123',
        'hello@123',
        'hello@gmail',
    ];

    foreach ($invalidEmails as $email) {
        $this->post('/register', [
            'name' => 'Validation Test',
            'email' => $email,
            'password' => 'SecurePassword123',
            'password_confirmation' => 'SecurePassword123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->assertDatabaseMissing('users', [
            'email' => $email,
        ]);
    }
}
public function test_login_rejects_invalid_email_formats(): void
{
    $invalidEmails = [
        'hello123',
        'hello@123',
        'hello@gmail',
    ];

    foreach ($invalidEmails as $email) {
        $this->post('/login', [
            'email' => $email,
            'password' => 'SecurePassword123',
        ])->assertSessionHasErrors([
            'email' => 'The email field format is invalid.',
        ]);

        $this->assertGuest();
    }
}
    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'bad'])->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'bad'])->assertStatus(429);
    }

    public function test_events_and_alerts_are_private_and_alerts_can_be_resolved(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $owner->securityEvents()->create(['event_type' => 'Private owner activity']);
        $alert = $owner->alerts()->create(['alert_type' => 'scan_failed', 'severity' => 'high', 'message' => 'Private owner alert']);
        $this->actingAs($other)->get('/security-events')->assertOk()->assertDontSee('Private owner activity');
        $this->get('/alerts')->assertOk()->assertDontSee('Private owner alert');
        $this->patch(route('alerts.update', $alert), ['status' => 'resolved'])->assertNotFound();
        $this->actingAs($owner)->get('/security-events')->assertOk()->assertSee('Private owner activity');
        $this->get('/alerts')->assertOk()->assertSee('Private owner alert');
        $this->patch(route('alerts.update', $alert), ['status' => 'resolved'])->assertRedirect();
        $this->assertSame('resolved', $alert->fresh()->status);
        $this->get('/alerts?status=open')->assertDontSee('Private owner alert');
        $this->patch(route('alerts.update', $alert), ['status' => 'invalid'])->assertSessionHasErrors('status');
    }

    public function test_upload_is_queued_and_worker_publishes_results_only_once(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $this->actingAs($user)->post('/scans', ['files' => [$this->file()]])->assertRedirect();
        $scan = Scan::first();
        $this->assertSame('pending', $scan->status);
        Queue::assertPushed(RunScan::class, fn ($job) => $job->scanId === $scan->id);
        $this->get(route('scans.show', $scan))->assertSee('Your scan is queued')->assertDontSee('No issues detected');
        (new RunScan($scan->id))->handle(app(ScanService::class));
        (new RunScan($scan->id))->handle(app(ScanService::class));
        $this->assertSame('completed', $scan->fresh()->status);
        $this->assertDatabaseCount('findings', 1);
        $this->assertDatabaseCount('alerts', 1);
    }

    public function test_failed_scan_has_no_partial_findings_and_can_be_retried(): void
    {
        $this->app->bind(Analyzer::class, fn () => new class implements Analyzer
        {
            private int $calls = 0;

            public function analyze(string $code, string $filename): array
            {
                if (++$this->calls === 2) {
                    throw new \RuntimeException('Test failure');
                }

                return (new PlaceholderAnalyzer)->analyze($code, $filename);
            }
        });
        $user = User::factory()->create();
        $this->actingAs($user)->post('/scans', ['files' => [$this->file(), $this->file()]])->assertRedirect();
        $scan = Scan::first();
        $this->assertSame('failed', $scan->status);
        $this->assertDatabaseCount('findings', 0);
        $this->get(route('scans.show', $scan))->assertSee('Results are not available')->assertDontSee('No issues detected')->assertSee('Retry scan');
        $this->assertDatabaseHas('alerts', ['user_id' => $user->id, 'alert_type' => 'scan_failed']);
        $this->app->bind(Analyzer::class, PlaceholderAnalyzer::class);
        $this->post(route('scans.retry', $scan))->assertRedirect();
        $this->assertSame('completed', $scan->fresh()->status);
        $this->assertDatabaseCount('findings', 2);
        $this->post(route('scans.retry', $scan))->assertSessionHasErrors('scan');
    }

    public function test_retry_is_owner_only_and_running_scans_cannot_be_deleted(): void
    {
        $owner = User::factory()->create();
        $scan = $owner->scans()->create(['status' => 'running']);
        $this->actingAs($owner)->delete(route('scans.destroy', $scan))->assertSessionHasErrors('scan');
        $this->assertModelExists($scan);
        $this->actingAs(User::factory()->create())->post(route('scans.retry', $scan))->assertNotFound();
    }

    public function test_job_for_deleted_scan_is_harmless(): void
    {
        (new RunScan(99999))->handle(app(ScanService::class));
        $this->assertDatabaseCount('scans', 0);
    }

    public function test_failed_worker_marks_scan_failed_once(): void
    {
        $scan = User::factory()->create()->scans()->create(['status' => 'running']);
        $job = new RunScan($scan->id);
        $job->failed(new \RuntimeException('timeout'));
        $job->failed(new \RuntimeException('timeout'));
        $this->assertSame('failed', $scan->fresh()->status);
        $this->assertDatabaseCount('alerts', 1);
    }

    public function test_analyzer_rejects_valid_json_with_failure_exit_code(): void
    {
        Process::fake(['*' => Process::result(output: '{"results":[],"errors":[]}', exitCode: 2)]);
        $this->expectException(\RuntimeException::class);
        app(SemgrepAnalyzer::class)->analyze('<?php echo 1;', 'a.php');
    }

    public function test_analyzer_rejects_partial_coverage_warnings(): void
    {
        Process::fake(['*' => Process::result(output: '{"results":[],"errors":[{"level":"warn","message":"parse error"}]}', exitCode: 0)]);
        $this->expectException(\RuntimeException::class);
        app(SemgrepAnalyzer::class)->analyze('<?php echo 1;', 'a.php');
    }

    private function file(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('sample.php', '<?php system($_GET["command"]);');
    }
}
