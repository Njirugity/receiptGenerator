<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !$request->is('logout')) {
            // Redirect authenticated users who try to access /login
            if ($request->is('login')) {
                return redirect('/receipt');
            }
        }

        return $next($request);
    }
}
