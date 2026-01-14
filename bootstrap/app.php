<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\HandleCors;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
       

    )
    ->withMiddleware(function (Middleware $middleware) {
         $middleware->append(HandleCors::class);
          $middleware->api([
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ]);
        // CRITICAL: Add Sanctum middleware to API group
        $middleware->api(prepend: [
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
       'throttle:api',
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
            ]);

        // Enable CORS middleware
        $middleware->validateCsrfTokens(except: [
            // Add routes that should skip CSRF if needed
        ]);

        $middleware->alias([
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();