<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Notifikasi Midtrans datang dari server Midtrans (tanpa token CSRF)
        $middleware->validateCsrfTokens(except: ['midtrans/webhook']);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
