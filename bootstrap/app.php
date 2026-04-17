<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // ── Trusted Proxies ──────────────────────────────────────────────────
        // Required for Octane + FrankenPHP / Cloudflare / any reverse proxy.
        // Without this, $request->ip() reads X-Forwarded-For naively and can
        // be spoofed, corrupting all audit log IP entries.
        // Set TRUSTED_PROXIES=* only if behind a known/controlled proxy.
        $middleware->trustProxies(
            headers: \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_AWS_ELB,
            at: env('TRUSTED_PROXIES', '127.0.0.1,::1'),
        );

        // ── Security Headers ─────────────────────────────────────────────────
        // Class defined at the bottom of AppServiceProvider.php to avoid
        // creating a new file. $middleware->append() requires a string class
        // name — Closures are NOT accepted (Laravel 12 API contract).
        $middleware->append(\App\Providers\SgiSecurityHeadersMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
