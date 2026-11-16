<?php

namespace App\Services;

use App\Contracts\Analyzer;
use App\Models\Finding;
use App\Models\Scan;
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
    public function __construct(private Analyzer $analyzer)
    {
    }

    public function run(Scan $scan): Scan
    {
        $scan->update(['status' => 'running', 'started_at' => now()]);

        try {
            foreach ($scan->scanFiles as $file) {
                // Read the file as text. It is never included or executed.
                $code = Storage::disk('local')->get($file->storage_path);

                if ($code === null) {
                    throw new RuntimeException('A stored file could not be read.');
                }

                $results = $this->analyzer->analyze($code, $file->original_filename);

                foreach ($results as $result) {
                    $file->findings()->create($this->clean($result));
                }
            }

            $scan->update(['status' => 'completed', 'completed_at' => now()]);
        } catch (Throwable $e) {
            // Write the real error to the log for developers, but show the
            // user a general message so we do not leak server details.
            report($e);

            $scan->update([
                'status' => 'failed',
                'completed_at' => now(),
                'error_message' => 'The scan could not be completed. Please try again.',
            ]);
        }

        return $scan;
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
