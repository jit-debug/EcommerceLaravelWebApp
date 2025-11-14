<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\SomeMiddleware;
use App\Http\Middleware\AdminMiddleware; // ✅ add this

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Example global middleware
        $middleware->append(SomeMiddleware::class);

        // ✅ Register your admin middleware alias here
        $middleware->alias([
            'alias_name' => SomeMiddleware::class,
            'admin' => AdminMiddleware::class, // 👈 this line is key
        ]);

        // If you want to add it to a middleware group:
        // $middleware->appendToGroup('web', [AdminMiddleware::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
