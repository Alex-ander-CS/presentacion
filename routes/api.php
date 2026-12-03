
<?php

use App\Http\Controllers\Api\DashboardStatsController;
use App\Http\Controllers\Api\PreferenceController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\V1\ProductCategoryController;
use App\Http\Controllers\Api\V2\ProductCategoryController
    as ProductCategoryControllerV2;
use App\Http\Middleware\AuditAccess;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API REST - VERSION 1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // Endpoint publico
    Route::get('health', fn () => response()->json([
        'status' => 'ok',
        'time' => now()->toIso8601String(),
    ]));

    // Endpoints protegidos
    Route::middleware([
        'auth:sanctum',
        AuditAccess::class,
    ])->group(function () {

        // Usuario autenticado
        Route::get('user', fn (Request $request) =>
            $request->user()
        );

        // Busqueda general
        Route::get('search', SearchController::class)
            ->name('api.search');

        // Estadisticas del dashboard
        Route::get(
            'dashboard/stats',
            DashboardStatsController::class
        )
            ->middleware(
                'permission:'.Permissions::DASHBOARD_VIEW
            )
            ->name('api.dashboard.stats');

        // Preferencias del usuario
        Route::patch(
            'preferences',
            PreferenceController::class
        )->name('api.preferences.update');

        /*
        |--------------------------------------------------------------------------
        | Gestion de categorias - V1
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'categorias',
            ProductCategoryController::class
        )
            ->except(['update'])
            ->parameters([
                'categorias' => 'category',
            ])
            ->names([
                'index' => 'api.v1.categorias.index',
                'store' => 'api.v1.categorias.store',
                'show' => 'api.v1.categorias.show',
                'destroy' => 'api.v1.categorias.destroy',
            ]);

        // PUT: Actualizacion completa
        Route::put(
            'categorias/{category}',
            [ProductCategoryController::class, 'update']
        )->name('api.v1.categorias.update');

        // PATCH: Actualizacion parcial
        Route::patch(
            'categorias/{category}',
            [ProductCategoryController::class, 'update']
        )->name('api.v1.categorias.patch');

    });

});

/*
|--------------------------------------------------------------------------
| API REST - VERSION 2
|--------------------------------------------------------------------------
*/

Route::prefix('v2')->middleware([
    'auth:sanctum',
    AuditAccess::class,
])->group(function () {

    // Listado mejorado de categorias
    Route::get(
        'categorias',
        [ProductCategoryControllerV2::class, 'index']
    )->name('api.v2.categorias.index');

});
