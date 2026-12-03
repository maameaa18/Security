<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * A scan that did not complete has no results, so it must never be
 * listed with "0 findings", which would look like clean code.
 */
class ScanHistoryDisplayTest extends TestCase
{
    use RefreshDatabase;

    private function scanWithOneFile(User $user, string $status): void
    {
        $user->scans()->create(['status' => $status])->scanFiles()->create([
            'original_filename' => 'a.php',
            'storage_path' => 'scans/x/a.txt',
            'file_size' => 10,
        ]);
    }

    public function test_unfinished_scans_do_not_show_zero_findings(): void
    {
        $user = User::factory()->create();

        foreach (['failed', 'pending', 'running'] as $status) {
            $this->scanWithOneFile($user, $status);
        }

        foreach (['/scans', '/dashboard'] as $page) {
            $html = $this->actingAs($user)->get($page)->assertOk()->getContent();

            $this->assertSame(3, substr_count($html, '<td>–</td>'), $page);
            $this->assertStringNotContainsString('<td>0</td>', $html, $page);
        }
    }

    public function test_a_completed_clean_scan_still_shows_zero(): void
    {
        $user = User::factory()->create();
        $this->scanWithOneFile($user, 'completed');

        foreach (['/scans', '/dashboard'] as $page) {
            $this->actingAs($user)->get($page)->assertOk()->assertSee('<td>0</td>', false);
        }
    }
}
