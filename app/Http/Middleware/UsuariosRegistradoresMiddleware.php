<?php

namespace App\Http\Middleware;

use Closure;

class UsuariosRegistradoresMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if($request->user()->role == 1 || $request->user()->role == 2 || $request->user()->role == 7)
            return $next($request);
        else
            return response()->view('errors.403');
    }
}
