<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOfficeManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()
                ->route('filament.office.auth.login')
                ->withErrors([
                    'email' => 'Unauthorized access. Authentication required.',
                ]);
        }

        $user = auth()->user();

        // Check if user has office_manager or office_role roles
        if (!$user->hasRole(['office_manager', 'office_role'])) {
            Auth::logout();
            return redirect()
                ->route('filament.office.auth.login')
                ->withErrors([
                    'email' => 'Unauthorized access. Only office managers are allowed.',
                ]);
        }

        // Ensure user has an associated office
        if (!$user->office) {
            Auth::logout();
            return redirect()
                ->route('filament.office.auth.login')
                ->withErrors([
                    'email' => 'Unauthorized access. No office associated with your account.',
                ]);
        }

        return $next($request);
    }
}

