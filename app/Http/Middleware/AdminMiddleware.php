<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        //  Vérifie si l'utilisateur est connecté ET est admin
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')
                   ->with('error', 'Access denied!');
        }

        return $next($request);
    }
}