<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SecurityController extends Controller
{
    public function events(Request $request)
    {
        return view('security.events', ['events' => $request->user()->securityEvents()->latest('id')->paginate(20)]);
    }

    public function alerts(Request $request)
    {
        $filters = $request->validate(['status' => ['nullable', Rule::in(['open', 'resolved'])]]);

        return view('security.alerts', [
            'alerts' => $request->user()->alerts()
                ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
                ->latest('id')->paginate(15)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function update(Request $request, Alert $alert)
    {
        abort_unless($alert->user_id == $request->user()->id, 404);
        $data = $request->validate(['status' => ['required', Rule::in(['open', 'resolved'])]]);
        $alert->update($data);

        return back()->with('status', 'Alert updated.');
    }
}
