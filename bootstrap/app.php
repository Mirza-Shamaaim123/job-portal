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
        //
     $middleware->alias([
    'user_check' => \App\Http\Middleware\Profile::class,
    'profile_check' => \App\Http\Middleware\User::class,
    'admin_check' => \App\Http\Middleware\CheckAdmin::class,
    'employer_check' => \App\Http\Middleware\EmployerCheck::class,
    'redirect_employer' => \App\Http\Middleware\RedirectEmployerFromHome::class
]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
