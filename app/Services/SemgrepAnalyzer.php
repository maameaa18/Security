<?php

namespace App\Services;

use App\Contracts\Analyzer;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The real vulnerability analyzer (David).
 *
 * It does not decide what a vulnerability is. That lives in the rule files
 * in semgrep/rules. This class runs the Semgrep engine with those rules on
 * one file, safely, and turns Semgrep's report into findings the scan
 * workflow can store.
 *
 * If anything goes wrong it throws instead of returning an empty list, so a
 * broken scan can never be shown to the user as "no vulnerabilities".
 */
class SemgrepAnalyzer implements Analyzer
{
    /** Our rules use four risk levels; the findings table allows three. */
    private const RISK_TO_SEVERITY = [
        'critical' => 'high',
        'high' => 'high',
        'medium' => 'medium',
        'low' => 'low',
    ];

    /** Fallback when a rule has no risk in its metadata. */
    private const SEMGREP_TO_SEVERITY = [
        'ERROR' => 'high',
        'WARNING' => 'medium',
        'INFO' => 'low',
    ];

    private string $binary;

    private string $rulesPath;

    private int $timeout;

    private string $workDir;

    public function __construct(
        ?string $binary = null,
        ?string $rulesPath = null,
        ?int $timeout = null,
        ?string $workDir = null,
    ) {
        $this->binary = $binary ?? config('services.semgrep.binary');
        $this->rulesPath = $rulesPath ?? config('services.semgrep.rules');
        $this->timeout = $timeout ?? config('services.semgrep.timeout');
        $this->workDir = $workDir ?? config('services.semgrep.work_dir');
    }

    public function analyze(string $code, string $filename): array
    {
        // Nothing to analyze, so there is no need to start Semgrep.
        if (trim($code) === '') {
            return [];
        }

        // Semgrep reads files, not strings, so the code is written to a
        // private folder for the length of the scan. The name is fixed
        // rather than the uploaded name, which the user controls.
        $dir = $this->workDir.'/'.Str::uuid();
        $target = $dir.'/scan.php';

        File::ensureDirectoryExists($dir, 0700);
        File::put($target, $code);

        try {
            $result = Process::timeout($this->timeout)
                ->env([
                    'SEMGREP_SEND_METRICS' => 'off',
                    'SEMGREP_ENABLE_VERSION_CHECK' => '0',
                    // Under a web server (e.g. php artisan serve) PHP may hand
                    // child processes an empty PATH, and Semgrep then cannot
                    // start its own helper programs. Pass PATH on explicitly.
                    'PATH' => getenv('PATH') ?: '/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin',
                ])
                ->run([
                    $this->binary, 'scan',
                    '--config', $this->rulesPath,
                    '--json',
                    '--quiet',
                    '--metrics=off',
                    '--disable-version-check',
                    '--no-git-ignore',
                    $target,
                ]);

            $report = $this->readReport($result->output(), $result->exitCode());

            return $this->toFindings($report['results']);
        } finally {
            // Runs whether the scan worked or not, so no copy of the
            // uploaded code is left behind.
            File::deleteDirectory($dir);
        }
    }

    /**
     * Check that Semgrep produced a usable report.
     *
     * A file with syntax errors is still scanned as far as possible, and
     * Semgrep reports that as a warning, so warnings are allowed. Anything
     * at error level (missing rules, a crash) fails the scan.
     */
    private function readReport(string $output, ?int $exitCode): array
    {
        $report = json_decode($output, true);

        if (! is_array($report) || ! isset($report['results']) || ! is_array($report['results'])) {
            throw new RuntimeException("Semgrep did not return a valid report (exit code {$exitCode}).");
        }

        foreach ($report['errors'] ?? [] as $error) {
            if (($error['level'] ?? null) === 'error') {
                throw new RuntimeException('Semgrep failed: '.($error['message'] ?? 'unknown error'));
            }
        }

        return $report;
    }

    /** Turn Semgrep results into the finding format in App\Contracts\Analyzer. */
    private function toFindings(array $results): array
    {
        $findings = [];

        foreach ($results as $result) {
            $meta = $result['extra']['metadata'] ?? [];
            $ruleId = $this->ruleId($result['check_id'] ?? 'unknown');
            $line = $result['start']['line'] ?? null;

            $description = $this->oneLine($result['extra']['message'] ?? '');
            if (! empty($meta['cwe'])) {
                $description .= ' ('.$meta['cwe'].')';
            }

            // One finding per rule per line, even if Semgrep matched twice.
            $findings[$ruleId.'|'.$line] = [
                'rule_id' => $ruleId,
                'title' => $meta['title'] ?? $ruleId,
                'severity' => $this->severity($meta['risk'] ?? null, $result['extra']['severity'] ?? null),
                'line_number' => $line,
                'description' => $description,
                'recommendation' => isset($meta['fix']) ? $this->oneLine($meta['fix']) : null,
            ];
        }

        usort($findings, fn ($a, $b) => [$a['line_number'], $a['rule_id']] <=> [$b['line_number'], $b['rule_id']]);

        return $findings;
    }

    /**
     * Semgrep puts the rules folder in front of the id
     * (e.g. "semgrep.rules.securescope.xss"); keep just "securescope.xss".
     */
    private function ruleId(string $checkId): string
    {
        return preg_match('/securescope\.[\w-]+$/', $checkId, $match) ? $match[0] : $checkId;
    }

    private function severity(?string $risk, ?string $semgrepSeverity): string
    {
        return self::RISK_TO_SEVERITY[strtolower((string) $risk)]
            ?? self::SEMGREP_TO_SEVERITY[strtoupper((string) $semgrepSeverity)]
            ?? 'medium';
    }

    /** The rule files wrap long text over several lines; join it back up. */
    private function oneLine(string $text): string
    {
        return trim(preg_replace('/\s+/', ' ', $text));
    }
}
