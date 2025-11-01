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
        // Register route middleware aliases
        $middleware->alias([
            'admin' => App\Http\Middleware\AdminOnly::class,
            'last_activity' => App\Http\Middleware\UpdateLastActivity::class,
            'log_activity' => App\Http\Middleware\LogActivity::class,
        ]);

        // Apply last activity tracking to all web routes
        $middleware->appendToGroup('web', App\Http\Middleware\UpdateLastActivity::class);
        $middleware->appendToGroup('web', App\Http\Middleware\LogActivity::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
