<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlatformAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->hasRole('platform_admin')) {
            Auth::logout();
            return redirect()
                ->route('filament.platform-admin.auth.login')
                ->withErrors([
                    'email' => 'Unauthorized access. Only platform administrators are allowed.',
                ]);
        }

        return $next($request);
    }
}
