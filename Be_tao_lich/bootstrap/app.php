<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'must_change_password' => \App\Http\Middleware\CheckMustChangePassword::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, \Illuminate\Http\Request $request) {
            if (!$request->is('api/*') && !$request->expectsJson()) {
                return null;
            }
            $bearer = (string) $request->bearerToken();
            $plain = str_contains($bearer, '|') ? explode('|', $bearer, 2)[1] : $bearer;
            $replaced = $plain !== '' && \Illuminate\Support\Facades\Cache::has('session_replaced:' . hash('sha256', $plain));

            return response()->json([
                'status'  => false,
                'code'    => $replaced ? 'SESSION_REPLACED' : 'UNAUTHENTICATED',
                'message' => $replaced
                    ? 'Tài khoản của bạn đã được đăng nhập ở nơi khác.'
                    : 'Chưa đăng nhập hoặc phiên làm việc đã hết hạn.',
            ], 401);
        });
    })->create();
