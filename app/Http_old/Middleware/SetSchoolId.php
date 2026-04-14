<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

use Closure;

class SetSchoolId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        $school_id = 0;
        $status = 0;

        if ($user) {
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
                Auth::guard('web')->logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect('/')->with('error', ($user->status == 0 || $status == 0) ? 'Your account is inactive. Please contact support.' : 'These credentials do not match our records.');
            }

            session(['school_id' => $school_id]);
            View::share('schoolId', $school_id);
        }
        return $next($request);
    }
}
