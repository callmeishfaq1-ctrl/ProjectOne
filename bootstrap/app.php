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
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'prevent-back-history' => \App\Http\Middleware\PreventBackHistory::class, // <--- YE ZAROORI HAI
        ]);
    })
    ->withMiddleware(function (Middleware $middleware) {
        
        // === YAHAN ALIASES REGISTER KAREIN ===
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'cart' => \App\Http\Middleware\Cartmiddleware::class,
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();