<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         if (!session()->has('user')) {
            return view('admin.login');
        }

        $role = session('user')['role'];

        if ($role !== 'admin') {
            return view('admin.login');
        }

        return $next($request);
    }
}

