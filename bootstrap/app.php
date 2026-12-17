<?php

use App\Exceptions\ContentLockedException;
use App\Exceptions\PlanLimitReachedException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up'
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [\App\Http\Middleware\SetLocale::class]);
        $middleware->alias([
            'child' => \App\Http\Middleware\EnsureChildContext::class,
            'parent' => \App\Http\Middleware\EnsureParentContext::class,
            'api.child' => \App\Http\Middleware\EnsureApiChildContext::class,
            'api.parent' => \App\Http\Middleware\EnsureApiParentContext::class,
            'marketer' => \App\Http\Middleware\EnsureMarketerAccount::class,
            'api.locale' => \App\Http\Middleware\SetApiLocale::class,
            'abilities' => CheckAbilities::class,
            'ability' => CheckForAnyAbility::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport(ContentLockedException::class);

        // API requests always receive JSON, even without an Accept header.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $e): bool => $request->is('api/*') || $request->expectsJson()
        );

        $exceptions->render(function (ContentLockedException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'code' => 'content_locked',
                ], 403);
            }

            return response()->view('errors.content-locked', [], 403);
        });

        $exceptions->render(function (PlanLimitReachedException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'code' => 'plan_limit_reached',
                ], 403);
            }

            return null;
        });
    })
    ->create();