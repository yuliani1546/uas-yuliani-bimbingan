<?php

use App\Exceptions\ApiException;
use App\Http\Middleware\EnsureRole;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

$errorResponse = static function (string $message, string $code, int $status, array $errors = []): JsonResponse {
    return response()->json([
        'message' => $message,
        'code' => $code,
        'errors' => $errors === [] ? (object) [] : $errors,
    ], $status);
};

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn (): ?string => null);

        $middleware->alias([
            'role' => EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) use ($errorResponse): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $exception): bool => $request->is('api/*')
        );

        $exceptions->render(function (Throwable $exception, Request $request) use ($errorResponse) {
            if (! $request->is('api/*')) {
                return null;
            }

            return match (true) {
                $exception instanceof ApiException => $errorResponse($exception->getMessage(), $exception->errorCode, $exception->statusCode, $exception->errors),
                $exception instanceof AuthenticationException => $errorResponse('Sesi berakhir. Masuk lagi.', 'TIDAK_TERAUTENTIKASI', 401),
                $exception instanceof AccessDeniedHttpException => $errorResponse('Anda tidak punya akses ke halaman ini.', 'DILARANG', 403),
                $exception instanceof ValidationException => $errorResponse('Isian belum benar.', 'VALIDASI_GAGAL', 422, $exception->errors()),
                $exception instanceof NotFoundHttpException => $errorResponse('Data tidak ditemukan.', 'TIDAK_DITEMUKAN', 404),
                default => null,
            };
        });
    })->create();
