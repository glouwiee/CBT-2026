<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileCompleted
{ //mastiin profil lengkap
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        if ($request->user() && !$request->user()->profile_completed) {
            return redirect()->route('profile.complete');
        }

        return $next($request);
    }
}