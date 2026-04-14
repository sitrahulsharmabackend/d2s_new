<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Closure;
use App\Models\Role;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Role mapping

        $row = Role::where('status','Y')->pluck('name','id')->toArray();;

        $types = array_map('strtolower', $row);

        // User role name (e.g. admin, school)
        $userRole = $types[Auth::user()->role_id] ?? null;

        // Roles passed from route: admin|school
        $allowedRoles = explode('|', $role);
        // Check access
        if (!in_array($userRole, $allowedRoles)) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'You do not have access to this page.');
        }

        return $next($request);
    }
}
