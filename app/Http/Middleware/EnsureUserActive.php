<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'user') {
            abort(403);
        }

        if (!$user->status_aktif) {
            auth()->logout();
            abort(403, 'Akun tidak aktif');
        }

        if (method_exists($user, 'isExpired') && $user->isExpired()) {
            auth()->logout();
            abort(403, 'Akun sudah expired');
        }

        return $next($request);
    }
}
