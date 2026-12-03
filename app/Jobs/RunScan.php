<?php

namespace App\Jobs;

use App\Models\Scan;
use App\Services\ScanService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class RunScan implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 360;

    public bool $failOnTimeout = true;

    public function __construct(public int $scanId) {}

    public function handle(ScanService $service): void
    {
        if ($scan = Scan::find($this->scanId)) {
            $service->run($scan);
        }
    }

    public function failed(?Throwable $exception): void
    {
        if ($scan = Scan::find($this->scanId)) {
            app(ScanService::class)->fail($scan);
        }
    }
}
