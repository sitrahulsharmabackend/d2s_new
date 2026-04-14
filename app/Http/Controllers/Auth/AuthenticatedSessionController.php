<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\{User, School};
use App\Providers\RouteServiceProvider;
use Illuminate\Http\{RedirectResponse, JsonResponse};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse  // RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        $user = Auth()->user();
        $user->last_logedin_at = now();
        $user->save();

        $school_id = 0;
        $status = 0;
        if ($user->role_id == 2) {
            $school_id = $user->school ? $user->school->id : 0;
            $status = $user->school && $user->school->status == 1 ? 1 : 0;
        } else if ($user->role_id > 2) {
            $school_id = $user->teacher ? $user->teacher->school_id : 0;
            $status = $user->teacher && $user->teacher->status == 1 ? 1 : 0;
            if ($status > 0) {
                $status = $user->teacher && $user->teacher->school && $user->teacher->school->status == 1 ? 1 : 0;
            }
        }

        if (($user->role_id > 1 && (empty($school_id) || $school_id < 1) || $user->status == 0)) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->back()->withErrors(['email' => ($user->status != 0 || $status != 0) ? 'Your account is inactive. Please contact support.' : 'These credentials do not match our records.']);
        }
        session(['school_id' => $school_id]);
        $session_id = \App\Models\Session::first()->id ?? 1;
        session(['session_id' => $session_id]);

        // return response()->json(['redirect' => route('dashboard')]);
        // return response()->json(['redirect'=>RouteServiceProvider::HOME]);
        return redirect()->route('dashboard')->with('success', 'Successfully Login.');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Successfully Logout.');
    }

    public function loginAs(Request $request, $id)
    {
        $user = User::find($id);
        if ($user->status != 1 || $user->deleted_at) {
            return redirect()->back()->with('error', 'The target user is inactive or deleted.');
        }

        if (Auth::check() && Auth::user()->is_admin) {
            $request->session()->put('admin_user_id', Auth::id());
            $auth = Auth::login($user);

            $school_id = 0;
            if ($user->role_id == 2) {
                $school_id = $user->school ? $user->school->id : 0;
            } else if ($user->role_id > 2) {
                $school_id = $user->teacher ? $user->teacher->school_id : 0;
            }
            $session_id = \App\Models\Session::first()->id ?? 1;
            session(['session_id' => $session_id]);
            session(['school_id' => $school_id]);
            // dd($auth);

            return redirect()->route('dashboard')->with('success', 'School Successfully Login.');
        }
        return redirect()->back()->with('error', 'You are not an admin!');
    }

    public function revertLogin(Request $request)
    {
        if ($request->session()->has('admin_user_id')) {
            $adminId = $request->session()->get('admin_user_id');
            $request->session()->forget('admin_user_id');
            Auth::loginUsingId($adminId);
        }
        return redirect()->route('dashboard')->with('success', 'Successfully Login.');
    }
}
