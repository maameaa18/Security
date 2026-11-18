<?php

namespace App\Http\Controllers;

use App\Models\SecurityEvent;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        return view('admin.users', ['users' => User::orderBy('name')->paginate(20)]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // Admins are provisioned from the command line, and cannot be disabled here.
        abort_if($user->role === 'admin', 403, 'Administrator accounts cannot be disabled here.');
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $user->is_active = (bool) $data['is_active'];
        $user->setRememberToken(null);
        $user->save();

        if (! $user->is_active && config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
        SecurityEvent::create([
            'user_id' => $request->user()->id,
            'event_type' => ($user->is_active ? 'user_activated:' : 'user_deactivated:').$user->id,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Account status updated.');
    }
}
