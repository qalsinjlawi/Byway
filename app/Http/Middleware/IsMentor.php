<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsMentor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first');
        }

        if (auth()->user()->role !== 'mentor') {
            abort(403, 'Unauthorized access. Mentors only.');
        }

        if (!auth()->user()->mentor) {
            return redirect()->route('dashboard')->with('error', 'Mentor profile not found');
        }

        return $next($request);
    }
}