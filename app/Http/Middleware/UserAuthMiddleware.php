<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAuthMiddleware
{
    public function handle($request, Closure $next)
{
    if (!session()->has('user')) {
        return redirect()->route('open.login');
    }

    return $next($request);
}
}