<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'check.admin' => \App\Http\Middleware\CheckAdmin::class,
            'role' => \App\Http\Middleware\CheckRole::class,
            'force.json' => \App\Http\Middleware\ForceJsonResponse::class,
        ]);

        // Add session middleware to API routes (needed for cart)
        $middleware->api(prepend: [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            // REMOVED: ValidateCsrfToken - API routes use Bearer tokens, not CSRF
        ]);

        // DO NOT apply force.json globally - let it be used only when needed
        // API routes will handle JSON automatically via Accept header
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Force JSON responses ONLY for API routes
        $exceptions->shouldRenderJsonWhen(function ($request, \Throwable $e) {
            // Only force JSON for /api/* routes
            if ($request->is('api/*')) {
                return true;
            }
            // For other routes, use default Laravel behavior
            return false;
        });
    })->create();
