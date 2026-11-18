<?php

namespace Tests\Feature;

use App\Contracts\Analyzer;
use App\Models\Scan;
use App\Models\User;
use App\Services\SemgrepAnalyzer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

/**
 * Checks for the real analyzer. These run Semgrep itself, so they are
 * skipped on a machine where Semgrep is not installed.
 * Run them with:  php artisan test --filter=SemgrepAnalyzer
 */
class SemgrepAnalyzerTest extends TestCase
{
    use RefreshDatabase;

    private string $workDir;

    protected function setUp(): void
    {
        parent::setUp();

        // Scans write their temporary files here instead of real storage.
        $this->workDir = sys_get_temp_dir().'/securescope-analyzer-test';
        config(['services.semgrep.work_dir' => $this->workDir]);
        File::deleteDirectory($this->workDir);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->workDir);

        parent::tearDown();
    }

    private function requireSemgrep(): void
    {
        if (! Process::run([config('services.semgrep.binary'), '--version'])->successful()) {
            $this->markTestSkipped('Semgrep is not installed.');
        }
    }

    private function analyzer(): SemgrepAnalyzer
    {
        return app(SemgrepAnalyzer::class);
    }

    public function test_the_rules_pass_their_own_semgrep_tests(): void
    {
        $this->requireSemgrep();

        // Each rule file has a matching .php file marking which lines must
        // and must not be flagged (see semgrep/rules).
        $result = Process::timeout(120)->run([
            config('services.semgrep.binary'), '--test', '--metrics=off', '--disable-version-check',
            config('services.semgrep.rules'),
        ]);

        $this->assertTrue($result->successful(), $result->output().$result->errorOutput());
    }

    public function test_sql_injection_is_reported_in_the_shape_the_workflow_expects(): void
    {
        $this->requireSemgrep();

        $code = "<?php\n\$id = \$_GET['id'];\n\$sql = \"SELECT * FROM users WHERE id = '\$id'\";\nmysqli_query(\$conn, \$sql);\n";

        $findings = $this->analyzer()->analyze($code, 'users.php');

        $this->assertSame([[
            'rule_id' => 'securescope.sql-injection',
            'title' => 'Possible SQL Injection',
            'severity' => 'high',
            'line_number' => 4,
            'description' => 'User input reaches a SQL query without being parameterised, so an attacker could change what the query does. (CWE-89)',
            'recommendation' => 'Use a prepared statement (mysqli_prepare or PDO::prepare) and pass the input as a bound parameter instead of building the query string.',
        ]], $findings);
    }

    public function test_safe_code_has_no_findings(): void
    {
        $this->requireSemgrep();

        $code = "<?php\n\$stmt = mysqli_prepare(\$conn, 'SELECT * FROM users WHERE id = ?');\n"
            ."mysqli_stmt_bind_param(\$stmt, 'i', \$_GET['id']);\n"
            ."echo htmlspecialchars(\$_GET['name'], ENT_QUOTES, 'UTF-8');\n";

        $this->assertSame([], $this->analyzer()->analyze($code, 'safe.php'));
    }

    public function test_critical_rules_are_stored_as_high_severity(): void
    {
        $this->requireSemgrep();

        $findings = $this->analyzer()->analyze("<?php\nsystem('ping ' . \$_GET['host']);\n", 'ping.php');

        $this->assertSame('securescope.command-injection', $findings[0]['rule_id']);
        $this->assertSame('high', $findings[0]['severity']);
    }

    public function test_findings_are_sorted_by_line_across_several_rules(): void
    {
        $this->requireSemgrep();

        $code = "<?php\n\$conn = mysqli_connect('localhost', 'root', 'hunter2', 'shop');\n"
            ."echo \$_GET['q'];\n"
            ."\$hash = md5(\$_POST['password']);\n";

        $findings = $this->analyzer()->analyze($code, 'mixed.php');

        $this->assertSame(
            [[2, 'securescope.hardcoded-credentials'], [3, 'securescope.xss'], [4, 'securescope.weak-password-hashing']],
            array_map(fn ($f) => [$f['line_number'], $f['rule_id']], $findings),
        );
    }

    public function test_a_file_with_syntax_errors_is_still_scanned(): void
    {
        $this->requireSemgrep();

        $code = "<?php\n\$id = \$_GET['id'];\nmysqli_query(\$conn, 'SELECT ' . \$id);\nfunction broken( {\n";

        $findings = $this->analyzer()->analyze($code, 'broken.php');

        $this->assertSame('securescope.sql-injection', $findings[0]['rule_id']);
        $this->assertSame(3, $findings[0]['line_number']);
    }

    public function test_empty_code_returns_no_findings_without_running_semgrep(): void
    {
        Process::fake();

        $this->assertSame([], $this->analyzer()->analyze("  \n", 'empty.php'));
        Process::assertNothingRan();
    }

    public function test_a_missing_semgrep_install_fails_loudly(): void
    {
        $analyzer = new SemgrepAnalyzer(binary: '/no/such/semgrep');

        $this->expectException(RuntimeException::class);
        $analyzer->analyze("<?php\necho 'hi';\n", 'a.php');
    }

    public function test_missing_rules_fail_loudly_instead_of_reporting_no_findings(): void
    {
        $this->requireSemgrep();

        $analyzer = new SemgrepAnalyzer(rulesPath: '/no/such/rules');

        $this->expectException(RuntimeException::class);
        $analyzer->analyze("<?php\necho \$_GET['q'];\n", 'a.php');
    }

    public function test_the_temporary_copy_of_the_code_is_always_deleted(): void
    {
        $this->requireSemgrep();

        $this->analyzer()->analyze("<?php\necho \$_GET['q'];\n", 'a.php');
        $this->assertSame([], File::directories($this->workDir));

        try {
            (new SemgrepAnalyzer(rulesPath: '/no/such/rules'))->analyze("<?php\necho 1;\n", 'a.php');
        } catch (RuntimeException) {
            // Expected; the point is what is left on disk afterwards.
        }
        $this->assertSame([], File::directories($this->workDir));
    }

    public function test_an_uploaded_file_is_scanned_by_the_real_analyzer(): void
    {
        $this->requireSemgrep();
        Storage::fake('local');

        $this->assertInstanceOf(SemgrepAnalyzer::class, app(Analyzer::class));

        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent('search.php', "<?php\n\$q = \$_GET['q'];\necho 'Results for ' . \$q;\n");

        $this->actingAs($user)->post('/scans', ['files' => [$file]]);

        $this->assertSame('completed', Scan::first()->status);
        $this->assertDatabaseHas('findings', [
            'rule_id' => 'securescope.xss',
            'line_number' => 3,
            'severity' => 'high',
            'status' => 'open',
        ]);
    }
}
