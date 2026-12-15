<?php

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\PreferenciasCookie;
use App\Http\Middleware\RestoreRememberedLogin;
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
        $middleware->web(append: [
            RestoreRememberedLogin::class,
            PreferenciasCookie::class,
        ]);

        $middleware->alias([
            'rol' => EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
