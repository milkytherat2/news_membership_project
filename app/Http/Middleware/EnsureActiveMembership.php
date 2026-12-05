<?php

namespace App\Http\Middleware;

use App\Services\MembershipService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveMembership
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Anda perlu login untuk mengakses halaman ini.');
        }

        $membershipService = app(MembershipService::class);
        if (! $membershipService->hasActiveMembership(Auth::user())) {
            return redirect()->route('membership.index')->with('error', 'Anda perlu membership aktif untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
