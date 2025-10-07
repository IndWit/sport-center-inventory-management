<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Define role hierarchy
        $roles = ['staff' => 1, 'manager' => 2, 'admin' => 3];
        
        $userLevel = $roles[$user->role] ?? 0;
        $requiredLevel = $roles[$role] ?? 0;
        
        if ($userLevel < $requiredLevel) {
            abort(403, 'Insufficient permissions.');
        }

        return $next($request);
    }
}
