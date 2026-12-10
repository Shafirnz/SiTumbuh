<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alat IoT mengirim data tanpa token CSRF (bukan dari browser),
        // jadi alamat ini dikecualikan. Keamanannya memakai ALAT_TOKEN.
        $middleware->validateCsrfTokens(except: ['api/alat/*']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
