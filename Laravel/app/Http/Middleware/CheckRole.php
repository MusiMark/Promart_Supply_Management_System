<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if($user->role !== $role){
            // Clear any unauthorized intended URL from the session
            $request->session()->forget('url.intended');

            return redirect($user->dashboardRoute());
        }

        return $next($request);
    }
}
