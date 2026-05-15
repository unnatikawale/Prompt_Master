<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('user')) {
            // Store the intended URL for redirecting after login
            if (!$request->expectsJson()) {
                $request->session()->put('url.intended', $request->url());
            }
            return redirect()->route('user.login')->with('error', 'Please login to access this page.');
        }

        return $next($request);
    }
}
