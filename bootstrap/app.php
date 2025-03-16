<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function (): void {
            Illuminate\Support\Facades\Route::middleware('web')->prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectUsersTo(fn (Request $request) => route('admin.dashboard'));
        $middleware->redirectGuestsTo(fn (Request $request) => route('admin.login'));
        $middleware->validateCsrfTokens(except: [
            'auto-deploy',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*') || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => [$e->getMessage()],
                ], $e->getStatusCode());
            }
        });

        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*') || $request->ajax()) {
                $errors = array_map(fn ($ers) => $ers[0], $e->errors());

                return response()->json([
                    'success' => false,
                    'errors' => $errors,
                ], $e->status ?? 500);
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => [
                        'Unauthenticated.' === $e->getMessage() ? $e->getMessage() : 'Authentication failed! Please login again',
                    ],
                ], 401);
            }
        });

        $exceptions->render(function (Exception $e, Request $request) {
            if ($request->is('api/*') || $request->ajax()) {
                $status = 422 === $e->getCode() ? 422 : 500;
                $message = $e->getMessage();
                if ('This action is unauthorized.' === $e->getMessage()) {
                    $status = 403;
                    $message = 'Your are not allowed to access this or perform this action';
                }

                return response()->json([
                    'success' => false,
                    'errors' => [$message],
                ], $status);
            }
        });
    })->create();
