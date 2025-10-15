<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $role = session('auth_role');
        $username = session('auth_username');
        $isAdmin = $role === 'Administrator' || $username === 'admin';
        if (!$isAdmin) {
            abort(403, 'Access denied. Administrator role required.');
        }
        return $next($request);
    }
}


