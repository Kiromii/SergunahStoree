<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage in routes: \App\Http\Middleware\RoleMiddleware::class . ':admin'
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $role = null)
    {
        // Ensure user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($role) {
            $userRole = null;
            if (method_exists($user, 'role') && $user->role) {
                $userRole = $user->role->name;
            }

            // Normalize both sides so middleware accepts values like "super", "Super Admin", "SuperAdmin"
            $normalize = function (?string $s): string {
                if (!$s)
                    return '';
                // lowercase first, then remove non-alphanumeric so uppercase letters are preserved correctly
                $s = strtolower($s);
                return preg_replace('/[^a-z0-9]+/', '', $s);
            };

            $normUser = $normalize($userRole);
            $normParam = $normalize($role);

            // allow exact match or partial/alias match (e.g. 'super' matches 'Super Admin')
            if ($normUser !== $normParam && strpos($normUser, $normParam) === false && strpos($normParam, $normUser) === false) {
                // Log details to help debug why a user was forbidden
                try {
                    Log::warning('RoleMiddleware: forbidden', [
                        'user_id' => $user->id ?? null,
                        'email' => $user->email ?? null,
                        'user_role' => $userRole,
                        'role_param' => $role,
                        'normUser' => $normUser,
                        'normParam' => $normParam,
                    ]);
                } catch (\Throwable $e) {
                    // ignore logging errors
                }

                abort(403);
            } else {
                // log allow for debugging if needed
                try {
                    Log::info('RoleMiddleware: allowed', [
                        'user_id' => $user->id ?? null,
                        'email' => $user->email ?? null,
                        'user_role' => $userRole,
                        'role_param' => $role,
                        'normUser' => $normUser,
                        'normParam' => $normParam,
                    ]);
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        }

        return $next($request);
    }
}
