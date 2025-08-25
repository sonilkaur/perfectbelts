<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $permissionId)
    {
        $admin = Auth::user();

        if (!$admin) {
            abort(403, 'Unauthorized');
        }

        // Super admin → bypass
        if ($admin->parent_id == 0 || is_null($admin->parent_id)) {
            return $next($request);
        }

        // Get permission name from config
        $permissionName = config('permissions')[$permissionId] ?? null;

        if (!$permissionName || !$admin->hasPermission($permissionId)) {
            abort(403, 'You do not have permission to access this page.');
        }
        return $next($request);
    }
}
