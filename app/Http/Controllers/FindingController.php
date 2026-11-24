<?php

namespace App\Http\Controllers;

use App\Models\Finding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FindingController extends Controller
{
    /**
     * All findings from the logged-in user's scans, with optional filters.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'severity' => ['nullable', Rule::in(Finding::SEVERITIES)],
            'status' => ['nullable', Rule::in(Finding::STATUSES)],
        ]);

        $userId = $request->user()->id;

        $findings = Finding::query()
            ->whereHas('scanFile.scan', fn ($query) => $query->where('user_id', $userId))
            ->when($filters['severity'] ?? null, fn ($query, $severity) => $query->where('severity', $severity))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->with('scanFile')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('findings.index', [
            'findings' => $findings,
            'filters' => $filters,
        ]);
    }

    /**
     * Change a finding's status (open, fixed, ignored) and keep a record
     * of the change in finding_history.
     */
    public function update(Request $request, Finding $finding)
    {
        // Only the owner of the scan may change its findings.
        abort_if($finding->scanFile->scan->user_id != $request->user()->id, 404);

        $data = $request->validate([
            'status' => ['required', Rule::in(Finding::STATUSES)],
        ]);

        DB::transaction(function () use ($finding, $data, $request) {
            $finding = Finding::whereKey($finding->id)->lockForUpdate()->firstOrFail();
            if ($data['status'] !== $finding->status) {
                $finding->history()->create([
                    'user_id' => $request->user()->id,
                    'old_status' => $finding->status,
                    'new_status' => $data['status'],
                ]);

                $finding->update(['status' => $data['status']]);
            }
        });

        return back()->with('status', 'Finding updated.');
    }
}
