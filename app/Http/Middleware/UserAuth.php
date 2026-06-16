<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserAuth
{
    public function handle(Request $request, Closure $next)
    {
        // 🔒 Check if user logged in
        if (!session()->has('user')) {
            return redirect('/login');
        }

        return $next($request);
    }
}