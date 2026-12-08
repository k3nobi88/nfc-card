<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        // Only block users explicitly assigned as Super Admin.
        abort_if(
            $request->user()?->is_super_admin === true,
            403,
            'Customer access only.'
        );

        return $next($request);
    }
}
