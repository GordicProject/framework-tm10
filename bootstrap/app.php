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
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'administrator' => \App\Http\Middleware\CheckAdministrator::class,
            'dokter' => \App\Http\Middleware\CheckDokter::class,
            'perawat' => \App\Http\Middleware\CheckPerawat::class,
            'resepsionis' => \App\Http\Middleware\CheckResepsionis::class,
            'pemilik' => \App\Http\Middleware\CheckPemilik::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
