<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthorizeUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first to access the dashboard.');
        }

        $user = Auth::user();
        if (!$user->role || !$user->role->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your account role is inactive.');
        }

        return $next($request);
    }
}