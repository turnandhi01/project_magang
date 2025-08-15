<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        if (!in_array(Auth::user()->role, (array) $role)) {
    abort(403, 'AKSES DITOLAK.');
}

        return $next($request);
    }
}
