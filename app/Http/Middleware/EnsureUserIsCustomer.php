<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            $request->user()?->is_super_admin === false,
            403,
            'Customer access only.'
        );

        return $next($request);
    }
}
