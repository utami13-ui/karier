<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php', // PASTIKAN BARIS INI ADA!
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Biar sekalian aman dites lewat Postman, tambahkan rute login di pengecualian CSRF
        $middleware->validateCsrfTokens(except: [
            'register',
            'login',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Blok ini wajib ada di Laravel 11 agar sistem eror tidak mogok
    })
    ->create();
