<?php

use Illuminate\Foundation\Application;
use App\Http\Middleware\ValidateApiKey;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => '/admin/login');

        $middleware->alias([
            'thibyan.launch' => \App\Http\Middleware\EnsureThibyanLaunched::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'quiz/api/*',
            'auth/*',
            'quiz/start',
            'quiz/submit',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
