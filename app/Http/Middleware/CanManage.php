<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanManage
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(auth()->user()?->role === 'manager', 403);

        return $next($request);
    }
}
