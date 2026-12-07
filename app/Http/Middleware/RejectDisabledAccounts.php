<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RejectDisabledAccounts
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if(($request->user()?->is_disabled ?? false) && ! $request->routeIs('logout'), 403);

        return $next($request);
    }
}
