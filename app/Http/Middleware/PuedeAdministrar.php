<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PuedeAdministrar
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if ($user && str_ends_with($user->email, '@panter.com')) {
            return $next($request);
        }

        abort(403, 'No tienes permiso para acceder.');
    }
}
