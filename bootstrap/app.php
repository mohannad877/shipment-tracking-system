<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CorsMiddleware;
use App\Http\Middleware\RefreshCsrfToken;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        \App\Providers\MailConfigServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => CheckRole::class,
            'role' => CheckRole::class,
            'cors' => CorsMiddleware::class,
            'refresh.csrf' => RefreshCsrfToken::class,
            'auth' => \App\Http\Middleware\Authenticate::class,
        ]);

        $middleware->api(
            prepend: [
                \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
                CorsMiddleware::class,
            ],
        );

        // Apply CSRF refresh middleware to web routes
        $middleware->web(append: [
            RefreshCsrfToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, $request) {
            // Let Laravel handle authentication exceptions (redirect to login)
            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return null;
            }

            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 500);
            }

            return response()->view('errors.500', ['exception' => $e], 500);
        });
    })->create();
