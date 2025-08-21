<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Auth\Middleware\Authenticate;
use App\Http\Middleware\HandleCookieToken;
use Symfony\Component\HttpFoundation\Response;

class CheckCookieThenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // First run the cookie.token middleware
        $cookieMiddleware = app(HandleCookieToken::class);

        // Wrap the auth middleware inside the cookie middleware
        return $cookieMiddleware->handle($request, function ($request) use ($next) {
            // Now run the auth:api middleware after cookie.token
            $authMiddleware = app(Authenticate::class);
            return $authMiddleware->handle($request, $next, 'api');
        });
    }
}
