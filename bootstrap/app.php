<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle Model Not Found (e.g., when route model binding fails)
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Resource not found.'], 404);
            }

            return response()->view('errors.404', [], 404);
        });

        // Handle Not Found HTTP exceptions
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Page not found.'], 404);
            }

            return response()->view('errors.404', [], 404);
        });

        // Handle 403 Forbidden exceptions
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, Request $request) {
            if ($e->getStatusCode() === 403) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'Forbidden.'], 403);
                }

                return response()->view('errors.403', [], 403);
            }

            if ($e->getStatusCode() === 429) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'Too many requests.'], 429);
                }

                return response()->view('errors.429', [], 429);
            }

            if ($e->getStatusCode() === 503) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'Service unavailable.'], 503);
                }

                return response()->view('errors.503', [], 503);
            }
        });

        // Handle 419 Session Expired
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Session expired. Please refresh the page.'], 419);
            }

            return response()->view('errors.419', [], 419);
        });

        // Log all exceptions
        $exceptions->report(function (\Throwable $e) {
            Log::error('Application Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
        });
    })->create();
