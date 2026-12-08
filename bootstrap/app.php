<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        using: function () {
            if (file_exists(base_path('routes/api.php'))) {
                Route::middleware('api')
                    ->prefix('api')
                    ->namespace('App\Http\Controllers')
                    ->group(base_path('routes/api.php'));
            }

            if (app()->environment('local') && config('app.debug') && config('dev_preview.enabled')) {
                Route::group([], base_path('routes/dev-preview.php'));
            }

            Route::middleware('web')
                ->namespace('App\Http\Controllers')
                ->group(base_path('routes/web.php'));
        },
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Aplica la política de caché de este endpoint también a los rechazos de autenticación.
        $middleware->prependToPriorityList(
            \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            \App\Http\Middleware\NoAlmacenarNotificaciones::class,
        );
        // Los identificadores (id, id_*) de rutas y formularios deben ser enteros.
        $middleware->appendToGroup('web', \App\Http\Middleware\ValidarIdsEnteros::class);
        // Las rutas GET que modifican datos solo se atienden desde el propio sistema.
        $middleware->appendToGroup('web', \App\Http\Middleware\ProtegerGetQueEscribe::class);
        $middleware->appendToGroup('api', \App\Http\Middleware\ValidarIdsEnteros::class);
        // Planeaciones e Investigación (NuevosModulosTesvb) usan 'permission:' de spatie en sus controladores;
        // aquí lo resuelven los roles del sistema.
        $middleware->alias(['permission' => \App\Http\Middleware\PermisoModulos::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
