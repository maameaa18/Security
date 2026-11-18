<?php

namespace App\Http\Controllers;

use App\Models\Finding;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * The numbers shown on the dashboard, for the logged-in user only.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $myFindings = fn () => Finding::query()
            ->whereHas('scanFile.scan', fn ($query) => $query->where('user_id', $user->id));

        // Open findings counted per severity, e.g. ['high' => 3, 'low' => 1].
        $openBySeverity = $myFindings()
            ->where('status', 'open')
            ->selectRaw('severity, count(*) as total')
            ->groupBy('severity')
            ->pluck('total', 'severity');

        return view('dashboard', [
            'totalScans' => $user->scans()->count(),
            'totalFindings' => $myFindings()->count(),
            'openFindings' => $myFindings()->where('status', 'open')->count(),
            'openBySeverity' => $openBySeverity,
            'recentScans' => $user->scans()
                ->withCount(['scanFiles', 'findings'])
                ->latest('id')
                ->take(5)
                ->get(),
        ]);
    }
}
