<?php

use App\Http\Middleware\EnsureRole;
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
            'role' => EnsureRole::class,
        ]);

        // Pegawai yang belum login diarahkan ke halaman login pegawai.
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Pegawai yang sudah login tidak perlu membuka halaman login lagi.
        $middleware->redirectUsersTo(fn () => auth()->user()?->homeRoute() ?? '/home');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
    })->create();
