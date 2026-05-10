<?php

use App\Http\Middleware\CheckSetup;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\MasterPinValidator;
use App\Http\Middleware\PosAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            CheckSetup::class,
        ]);

        // Exempt Mayar webhook from CSRF protection
        $middleware->validateCsrfTokens(except: [
            'webhook/mayar',
        ]);

        // Register middleware aliases
        $middleware->alias([
            'master_pin' => MasterPinValidator::class,
            'pos_auth' => PosAuth::class,
        ]);
        // Redirect authenticated users to admin dashboard (since standard auth is only for admin)
        $middleware->redirectUsersTo(function () {
            return '/admin';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
