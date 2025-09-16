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
    ->withMiddleware(function (Middleware $middleware) {
        // Register your middleware aliases here
        $middleware->alias([
            'auth' => App\Http\Middleware\Authenticate::class,
            'guest' => App\Http\Middleware\RedirectIfAuthenticated::class,
            'admin' => App\Http\Middleware\AdminMiddleware::class,
        ]);
        
        // Add middleware to groups if needed
        $middleware->web(append: [
            // Add middleware to web group
        ]);
        
        $middleware->api(append: [
            // Add middleware to api group
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();