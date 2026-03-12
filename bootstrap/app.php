<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function(){
            //Refining the route configuration for the admin routes
            Route::prefix('admin')
                ->middleware('web', 'auth') // Assuming you want to protect admin routes with authentication
                ->name('admin.')
                ->group(base_path('routes/admin.php'));
               // ->group(__DIR__.'/../routes/admin.php');
                }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
