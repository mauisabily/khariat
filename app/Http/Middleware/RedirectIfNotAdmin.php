<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            $redirects = [
                'user' => '/user',
                'superadmin' => '/superadmin',
            ];
            return redirect($redirects[auth()->user()->role] ?? '/login');
        }

        return $next($request);
    }
}
