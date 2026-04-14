<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Closure;

class AddSchoolRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->merge([
            'school_key' => 'SCHOOL123456'  // static key example
        ]);

        if (auth()->check()) {
            $schoolId = $sessionId = 0;
            $user = auth()->user();
            if ($user->role_id == 2) {
                $school = $user->school;
                if($school){
                    $schoolId = $school->id ?? 0;
                    $sessionId = $school->session_id ?? 1;
                }
            } else if ($user->role_id > 2) {
                $schoolId = auth()->user()->teacher ? auth()->user()->teacher->school_id : 0;
            }
            $request->merge([
                'school_id' => $schoolId,
                'session_id' => $sessionId,  // fallback session
            ]);
            Log::info('School Request:', [
                'school_id' => $schoolId,
                'session_id' => $sessionId,
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'user_id' => auth()->id() ?? 'guest',
            ]);
            // $request->merge([
            //     'school_id'  => auth()->user()->school_id,
            //     'session_id' => auth()->user()->current_session_id ?? 1, // fallback session
            // ]);
        }

        return $next($request);
    }
}
