<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureThibyanLaunched
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('services.thibyan.public_enabled')) {
            return $next($request);
        }

        if (Auth::guard('admin')->check()) {
            return $next($request);
        }

        $expected = (string) config('services.thibyan.preview_secret', '');
        $querySecret = (string) $request->query('preview', '');
        $cookieSecret = (string) $request->cookie('thibyan_preview', '');

        if ($expected !== '') {
            if ($querySecret !== '' && hash_equals($expected, $querySecret)) {
                $response = $next($request);
                return $response->withCookie(cookie(
                    'thibyan_preview',
                    $expected,
                    720,
                    '/',
                    null,
                    $request->isSecure(),
                    true,
                    false,
                    'lax'
                ));
            }

            if ($cookieSecret !== '' && hash_equals($expected, $cookieSecret)) {
                return $next($request);
            }
        }

        abort(404);
    }
}
