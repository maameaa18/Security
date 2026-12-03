<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScanRequest;
use App\Jobs\RunScan;
use App\Models\Scan;
use App\Services\ScanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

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
    public function store(StoreScanRequest $request)
    {
        // A transaction means: save everything, or save nothing.
        $stored = [];
        try {
            $scan = DB::transaction(function () use ($request, &$stored) {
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
                    if ($path === false) {
                        throw new RuntimeException('Unable to store uploaded file.');
                    }
                    $stored[] = $path;

                    $scan->scanFiles()->create([
                        'original_filename' => $this->safeName($file->getClientOriginalName()),
                        'storage_path' => $path,
                        'file_size' => $file->getSize(),
                    ]);
                }

                $request->user()->securityEvents()->create(['event_type' => 'Scan #'.$scan->id.' uploaded', 'ip_address' => $request->ip()]);

                return $scan;
            });
        } catch (Throwable $e) {
            Storage::disk('local')->delete($stored);
            report($e);

            return back()->withErrors(['files' => 'The upload could not be saved. Please try again.']);
        }

        $this->dispatch($scan);

        return redirect()
            ->route('scans.show', $scan)
            ->with('status', 'Upload saved. Your scan has been submitted.');
    }

    /**
     * One scan with its files and findings.
     */
    public function show(Request $request, Scan $scan)
    {
        $this->ensureOwner($request, $scan);

        $scan->load('scanFiles.findings.history.user');

        return view('scans.show', ['scan' => $scan]);
    }

    /**
     * Delete a scan, its stored files and its findings.
     */
    public function destroy(Request $request, Scan $scan)
    {
        $this->ensureOwner($request, $scan);

        // Lock against a worker claiming a pending scan during deletion.
        return DB::transaction(function () use ($request, $scan) {
            $scan = Scan::whereKey($scan->id)->lockForUpdate()->firstOrFail();
            if ($scan->status === 'running') {
                return back()->withErrors(['scan' => 'Wait for this scan to finish before deleting it.']);
            }

            if (! Storage::disk('local')->deleteDirectory('scans/'.$scan->id)) {
                return back()->withErrors(['scan' => 'The stored files could not be deleted. Please try again.']);
            }

            // The database removes the scan's files and findings with it
            // (cascadeOnDelete in the migrations).
            $scan->delete();
            $request->user()->securityEvents()->create(['event_type' => 'Scan #'.$scan->id.' deleted', 'ip_address' => $request->ip()]);

            return redirect()
                ->route('scans.index')
                ->with('status', 'Scan deleted.');
        });
    }

    public function retry(Request $request, Scan $scan)
    {
        $this->ensureOwner($request, $scan);
        if (! Scan::whereKey($scan->id)->where('status', 'failed')->update([
            'status' => 'pending', 'started_at' => null, 'completed_at' => null, 'error_message' => null,
        ])) {
            return back()->withErrors(['scan' => 'Only failed scans can be retried.']);
        }
        $request->user()->securityEvents()->create(['event_type' => 'Scan #'.$scan->id.' retried', 'ip_address' => $request->ip()]);
        $this->dispatch($scan->refresh());

        return redirect()->route('scans.show', $scan)->with('status', 'Scan submitted again.');
    }

    private function dispatch(Scan $scan): void
    {
        try {
            RunScan::dispatch($scan->id);
        } catch (Throwable $e) {
            report($e);
            app(ScanService::class)->fail($scan);
        }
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
