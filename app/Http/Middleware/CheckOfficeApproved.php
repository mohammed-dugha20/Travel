<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckOfficeApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect('/office/login');
        }

        $user = auth()->user();

        // Check if user has an office
        if (!$user->office) {
            auth()->logout();
            return redirect('/office/login')->withErrors(['error' => 'No office associated with this account.']);
        }

        $office = $user->office;

        // Check office status
        if ($office->status === 'pending') {
            return redirect()->route('office.pending');
        }

        if ($office->status === 'rejected') {
            return redirect()->route('office.rejected');
        }

        if ($office->status === 'suspended') {
            return redirect()->route('office.suspended');
        }

        // Office is approved, allow access
        return $next($request);
    }
}
