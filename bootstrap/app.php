<?php

use App\Http\Middleware\AuditAccess;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\TrackPageVisit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Models\ProductCategory;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->encryptCookies(
            except: ['appearance', 'sidebar_state']
        );

        $middleware->statefulApi();

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        $middleware->web(append: [
            TrackPageVisit::class,
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AuditAccess::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Respuestas JSON para las solicitudes API
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) =>
                $request->is('api/*') || $request->expectsJson(),
        );

        // Personalizar error 404 de categorias
        $exceptions->render(function (
            NotFoundHttpException $exception,
            Request $request
        ) {
            $previous = $exception->getPrevious();

            if (
                $request->is('api/v1/categorias/*') &&
                $previous instanceof ModelNotFoundException &&
                $previous->getModel() === ProductCategory::class
            ) {
                return response()->json([
                    'message' => 'La categoria solicitada no existe.',
                ], 404);
            }

            return null;
        });

    })->create();
