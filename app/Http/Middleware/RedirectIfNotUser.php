<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role !== 'user') {
            return redirect(auth()->user()->role === 'admin' ? '/admin' : '/login');
        }

        return $next($request);
    }
}
