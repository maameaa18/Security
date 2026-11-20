<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScanRequest;
use App\Models\Scan;
use App\Services\ScanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ScanController extends Controller
{
    /**
     * Scan history: the logged-in user's own scans, newest first.
     */
    public function index(Request $request)
    {
        $scans = $request->user()->scans()
            ->withCount(['scanFiles', 'findings'])
            ->latest('id')
            ->paginate(10);

        return view('scans.index', ['scans' => $scans]);
    }

    /**
     * Show the upload form.
     */
    public function create()
    {
        return view('scans.create');
    }

    /**
     * Receive uploaded files, store them safely, then run the scan.
     * StoreScanRequest has already rejected anything that failed the checks.
     */
    public function store(StoreScanRequest $request, ScanService $scanService)
    {
        // A transaction means: save everything, or save nothing.
        $scan = DB::transaction(function () use ($request) {
            $scan = $request->user()->scans()->create(['status' => 'pending']);

            foreach ($request->file('files') as $file) {
                // Store under a random name ending in .txt, inside
                // storage/app/private. That folder is not reachable from
                // the web, and a .txt file is never run as PHP.
                $path = $file->storeAs(
                    'scans/'.$scan->id,
                    Str::uuid().'.txt',
                    'local'
                );

                $scan->scanFiles()->create([
                    'original_filename' => $this->safeName($file->getClientOriginalName()),
                    'storage_path' => $path,
                    'file_size' => $file->getSize(),
                ]);
            }

            return $scan;
        });

        $scanService->run($scan);

        // Only say the scan finished if it really did. A failed scan gets
        // no success message; its results page shows the error instead.
        if ($scan->status !== 'completed') {
            return redirect()->route('scans.show', $scan);
        }

        $count = $scan->findings()->count();

        return redirect()
            ->route('scans.show', $scan)
            ->with('status', $count === 0
                ? 'Scan finished. No problems were found.'
                : 'Scan finished. '.$count.' '.($count === 1 ? 'problem was' : 'problems were').' found.');
    }

    /**
     * One scan with its files and findings.
     */
    public function show(Request $request, Scan $scan)
    {
        $this->ensureOwner($request, $scan);

        $scan->load('scanFiles.findings');

        return view('scans.show', ['scan' => $scan]);
    }

    /**
     * Delete a scan, its stored files and its findings.
     */
    public function destroy(Request $request, Scan $scan)
    {
        $this->ensureOwner($request, $scan);

        Storage::disk('local')->deleteDirectory('scans/'.$scan->id);

        // The database removes the scan's files and findings with it
        // (cascadeOnDelete in the migrations).
        $scan->delete();

        return redirect()
            ->route('scans.index')
            ->with('status', 'Scan deleted.');
    }

    /**
     * Users may only see their own scans. We answer 404 (not found)
     * so nobody can even tell that another user's scan exists.
     */
    private function ensureOwner(Request $request, Scan $scan): void
    {
        abort_if($scan->user_id != $request->user()->id, 404);
    }

    /**
     * The name the user's computer sent is only kept for display.
     * Strip any folder parts and odd characters from it.
     */
    private function safeName(string $name): string
    {
        $name = basename(str_replace('\\', '/', $name));
        $name = preg_replace('/[^A-Za-z0-9._ -]/', '_', $name);

        return Str::limit($name, 200, '') ?: 'file.php';
    }
}
