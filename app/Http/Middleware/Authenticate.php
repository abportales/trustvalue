<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Response;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            abort(response()->json([
                'status' => 0,
                'title' => 'HTTP_UNAUTHORIZED',
                'msg' => 'No enviaste tu token o tu token ha caducado, intenta proporcionando un nuevo token iniciando sesión nuevamente.',
            ], Response::HTTP_UNAUTHORIZED));
        }
    }
}
