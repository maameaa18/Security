<?php

namespace App\Services;

use App\Contracts\Analyzer;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use RuntimeException;

class SemgrepAnalyzer implements Analyzer
{
    private const RISK_TO_SEVERITY = [
        'critical' => 'high',
        'high' => 'high',
        'medium' => 'medium',
        'low' => 'low',
    ];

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
        if (trim($code) === '') {
            return [];
        }

        $dir = $this->workDir.'/'.Str::uuid();
        $target = $dir.'/scan.php';

        File::ensureDirectoryExists($dir, 0700);
        try {
            if (File::put($target, $code) === false) {
                throw new RuntimeException('Unable to prepare source for analysis.');
            }
            $result = Process::timeout($this->timeout)
                ->path($dir)
                ->env([
                    'SEMGREP_SEND_METRICS' => 'off',
                    'SEMGREP_ENABLE_VERSION_CHECK' => '0',
                ])
                ->run([
                    $this->binary, 'scan',
                    '--config', $this->rulesPath,
                    '--json',
                    '--quiet',
                    '--metrics=off',
                    '--disable-version-check',
                    '--no-git-ignore',
                    'scan.php',
                ]);

            $report = $this->readReport($result->output(), $result->exitCode());

            return $this->toFindings($report['results']);
        } finally {
            File::deleteDirectory($dir);
        }
    }

    private function readReport(string $output, ?int $exitCode): array
    {
        $report = json_decode($output, true);

        if (! is_array($report) || ! isset($report['results']) || ! is_array($report['results'])) {
            throw new RuntimeException("Semgrep did not return a valid report (exit code {$exitCode}).");
        }

        if ($exitCode !== 0) {
            throw new RuntimeException("Semgrep exited unsuccessfully ({$exitCode}).");
        }
        if (! empty($report['errors'])) {
            throw new RuntimeException('Semgrep could not completely analyze this file.');
        }

        return $report;
    }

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

    private function oneLine(string $text): string
    {
        return trim(preg_replace('/\s+/', ' ', $text));
    }
}
