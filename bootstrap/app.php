<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\TestMiddleware;
use App\Http\Middleware\UserRoleMiddleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // global middleware
        // $middleware->append(TestMiddleware::class);
        // group middleware
        // $middleware->web(append:[
        //     TestMiddleware::class,
        // ]);
        $middleware->redirectUsersTo(fn (Request $request) => route('home'));
        $middleware->redirectGuestsTo(fn (Request $request) => route('login.show'));
        $middleware->alias([
            'role' => UserRoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
