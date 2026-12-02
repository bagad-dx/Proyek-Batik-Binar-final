<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// Helper global (site_content(), site_image()) — dimuat langsung
// karena composer dump-autoload bermasalah di environment ini.
require_once __DIR__ . '/../app/helpers.php';

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Percayai reverse proxy Railway agar skema HTTPS & IP client terbaca akurat
        $middleware->trustProxies(at: '*');

        // Frontend terpisah (folder frontend/, port lain) menembak /api via fetch:
        // aktifkan CORS agar header Access-Control-Allow-Origin terkirim.
        $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);
        $middleware->alias(['role' => \App\Http\Middleware\EnsureRole::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();