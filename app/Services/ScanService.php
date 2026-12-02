<?php

namespace App\Services;

use App\Contracts\Analyzer;
use App\Models\Finding;
use App\Models\Scan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Runs a scan: hands each uploaded file to the analyzer and saves
 * whatever the analyzer reports into the findings table.
 */
class ScanService
{
    public function __construct(private Analyzer $analyzer) {}

    public function run(Scan $scan): Scan
    {
        // Claim once, including when a queue message is delivered twice.
        if (! Scan::whereKey($scan->id)->where('status', 'pending')
            ->update(['status' => 'running', 'started_at' => now(), 'error_message' => null])) {
            return $scan->refresh();
        }
        $scan->refresh();

        try {
            $findings = [];
            foreach ($scan->scanFiles as $file) {
                // Read the file as text. It is never included or executed.
                $code = Storage::disk('local')->get($file->storage_path);

                if ($code === null) {
                    throw new RuntimeException('A stored file could not be read.');
                }

                $results = $this->analyzer->analyze($code, $file->original_filename);

                foreach ($results as $result) {
                    $findings[] = ['scan_file_id' => $file->id] + $this->clean($result);
                }
            }

            // Publish all results together; partial scans must never look clean.
            DB::transaction(function () use ($scan, $findings) {
                foreach ($findings as $finding) {
                    Finding::create($finding);
                }
                $scan->update(['status' => 'completed', 'completed_at' => now()]);
                $scan->user->securityEvents()->create(['event_type' => 'Scan #'.$scan->id.' completed']);
                $high = count(array_filter($findings, fn ($f) => $f['severity'] === 'high'));
                if ($high > 0) {
                    $scan->user->alerts()->create([
                        'alert_type' => 'scan_findings', 'severity' => 'high',
                        'message' => "Scan #{$scan->id} found {$high} high-severity issue(s). Review your findings.",
                        'status' => 'open',
                    ]);
                }
            });
        } catch (Throwable $e) {
            // Write the real error to the log for developers, but show the
            // user a general message so we do not leak server details.
            report($e);

            $this->fail($scan);
        }

        return $scan;
    }

    public function fail(Scan $scan): void
    {
        DB::transaction(function () use ($scan) {
            $changed = Scan::whereKey($scan->id)->whereIn('status', ['pending', 'running'])->update([
                'status' => 'failed', 'completed_at' => now(),
                'error_message' => 'The scan could not be completed. No complete results are available. Retry the scan or contact the administrator.',
            ]);
            if ($changed) {
                $scan->user->securityEvents()->create(['event_type' => 'Scan #'.$scan->id.' failed']);
                $scan->user->alerts()->create([
                    'alert_type' => 'scan_failed', 'severity' => 'medium',
                    'message' => 'Scan #'.$scan->id.' failed. Its files have not been confirmed safe.',
                    'status' => 'open',
                ]);
            }
        });
        $scan->refresh();
    }

    /**
     * Make sure one analyzer result is safe to store, whatever the
     * analyzer sent back.
     */
    private function clean(array $result): array
    {
        $severity = strtolower((string) ($result['severity'] ?? ''));

        if (! in_array($severity, Finding::SEVERITIES, true)) {
            $severity = 'medium';
        }

        $line = $result['line_number'] ?? null;

        return [
            'rule_id' => Str::limit((string) ($result['rule_id'] ?? 'UNKNOWN'), 100, ''),
            'title' => Str::limit((string) ($result['title'] ?? 'Untitled finding'), 255, ''),
            'severity' => $severity,
            'line_number' => is_numeric($line) && $line > 0 ? (int) $line : null,
            'description' => (string) ($result['description'] ?? ''),
            'recommendation' => isset($result['recommendation']) ? (string) $result['recommendation'] : null,
            'status' => 'open',
        ];
    }
}
