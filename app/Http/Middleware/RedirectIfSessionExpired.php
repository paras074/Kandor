<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfSessionExpired
{
    public function handle($request, Closure $next)
    {
        // Check if the user is authenticated and the session has expired.
        if (Auth::check() && $request->session()->has('last_activity')) {
            $lastActivity = $request->session()->get('last_activity');
           // $sessionTimeout = config('session.lifetime') * 60; // Convert lifetime from minutes to seconds
            $sessionTimeout = config('session.lifetime') * 60;
            if (time() - $lastActivity > $sessionTimeout) {
                // Session has expired. Redirect to another page.
                return redirect('/timeout');
            }
        }
        // Update the last activity timestamp.
        $request->session()->put('last_activity', time());
        return $next($request);
    }
}

