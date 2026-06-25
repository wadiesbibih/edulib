<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . "/../routes/web.php",
        api: __DIR__ . "/../routes/api.php",
        commands: __DIR__ . "/../routes/console.php",
        health: "/up",
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            "director" => \App\Http\Middleware\AdminMiddleware::class,
            "trainee"  => \App\Http\Middleware\TraineeMiddleware::class,
        ]);

        // Force JSON responses for all API routes (validation errors, etc.)
        $middleware->api(
            append: [\App\Http\Middleware\ForceJsonResponse::class],
        );

        // Add security headers to all API responses
        $middleware->api(
            append: [\App\Http\Middleware\SecurityHeadersMiddleware::class],
        );

        $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // 401 — Unauthenticated
        $exceptions->render(function (
            AuthenticationException $e,
            Request $request,
        ) {
            if ($request->is("api/*") || $request->expectsJson()) {
                return response()->json(
                    ["message" => "Unauthenticated."],
                    401,
                );
            }
        });

        // 404 — Model not found (findOrFail, etc.)
        $exceptions->render(function (
            ModelNotFoundException $e,
            Request $request,
        ) {
            if ($request->is("api/*") || $request->expectsJson()) {
                return response()->json(
                    ["message" => "Resource not found."],
                    404,
                );
            }
        });

        // 422 — Validation errors (fallback, FormRequests already handle this)
        $exceptions->render(function (
            ValidationException $e,
            Request $request,
        ) {
            if ($request->is("api/*") || $request->expectsJson()) {
                return response()->json(
                    [
                        "message" => $e->getMessage(),
                        "errors"  => $e->errors(),
                    ],
                    422,
                );
            }
        });

        // 500 — Unexpected server errors (log full details, return safe message)
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is("api/*") || $request->expectsJson()) {
                // Only catch truly unexpected errors (not HTTP exceptions)
                if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                    return response()->json(
                        ["message" => $e->getMessage() ?: "HTTP Error"],
                        $e->getStatusCode(),
                    );
                }
                \Illuminate\Support\Facades\Log::error('Unhandled API exception', [
                    'message' => $e->getMessage(),
                    'file'    => $e->getFile(),
                    'line'    => $e->getLine(),
                    'trace'   => $e->getTraceAsString(),
                ]);
                return response()->json(
                    ["message" => "An unexpected server error occurred."],
                    500,
                );
            }
        });
    })
    ->create();
