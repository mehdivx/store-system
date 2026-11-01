<?php

use App\Http\Middleware\EnsureAdminAccess;
use App\Http\Middleware\EnforceRememberLoginExpiry;
use App\Http\Middleware\EncryptedUrlMiddleware;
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
        $middleware->alias([
            'admin' => EnsureAdminAccess::class,
        ]);

        $middleware->appendToGroup('web', [
            EnforceRememberLoginExpiry::class,
        ]);

        $middleware->prepend(EncryptedUrlMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
