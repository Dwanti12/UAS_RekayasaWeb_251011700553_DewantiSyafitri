<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // 401: belum login / token salah
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Belum login. Sertakan token Bearer yang valid.',
                    'data'    => null,
                ], 401);
            }
        });

        // 403, 404, 405, dll.
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($request->is('api/*')) {
                $status = $e->getStatusCode();
                $pesan = match ($status) {
                    403     => 'Akses ditolak. Hanya admin yang boleh melakukan aksi ini.',
                    404     => 'Endpoint atau data tidak ditemukan.',
                    405     => 'Metode HTTP tidak diizinkan.',
                    default => $e->getMessage() ?: 'Terjadi kesalahan.',
                };

                return response()->json([
                    'success' => false,
                    'message' => $pesan,
                    'data'    => null,
                ], $status);
            }
        });
    })->create();