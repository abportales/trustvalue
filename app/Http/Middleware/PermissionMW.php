<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class PermissionMW
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guest()) {
            return redirect('/login');
        }
        $route = $request->route()?->getName();
        if (! $request->user()->can($route)) {
                abort(response()->json([
                    'status' => 0,
                    'title' => 'HTTP_FORBIDDEN',
                    'msg' => 'No tienes permisos para realizar la petición: ' . $route,
                ], Response::HTTP_FORBIDDEN));
            }
        return $next($request);
    }
}
