<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'token' => \App\Http\Middleware\TokenAuth::class,
            'forceJson' => \App\Http\Middleware\ForceJson::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle 401 Unauthenticated errors on API routes
        $exceptions->render(function (Throwable $e, $request) {
            // Return JSON for unauthenticated requests on API routes
            if ($request->is('api/*')) {
                // Unauthenticated (Sanctum token missing)
                if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Token tidak ditemukan atau tidak valid'
                    ], 401);
                }
                
                // Authorization failed
                if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda tidak memiliki akses untuk resource ini'
                    ], 403);
                }
            }
            
            // Return default behavior for non-API routes
            return null;
        });
    })->create();
