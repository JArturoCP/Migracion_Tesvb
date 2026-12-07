<?php

/*
 * Planeaciones (integrado desde NuevosModulosTesvb) contra la MySQL local (.env), dentro de una transacción
 * que se revierte: el docente entra a "Planear" pero no a los catálogos; el jefe de división entra a todo;
 * ninguna pantalla responde 500 y todas se abren dentro del panel. Se omite si no hay MySQL.
 */

use App\Http\Middleware\PermisoModulos;
use Illuminate\Support\Facades\DB;

uses(Tests\TestCase::class);

beforeEach(function () {
    $env = \Dotenv\Dotenv::parse(@file_get_contents(base_path('.env')) ?: '');
    if (($env['DB_CONNECTION'] ?? '') !== 'mysql') {
        $this->markTestSkipped('No hay base MySQL configurada en .env');
    }
    config([
        'database.connections.mysql' => array_merge(config('database.connections.mysql'), [
            'host' => $env['DB_HOST'] ?? '127.0.0.1', 'port' => $env['DB_PORT'] ?? '3306', 'database' => $env['DB_DATABASE'] ?? '',
            'username' => $env['DB_USERNAME'] ?? '', 'password' => $env['DB_PASSWORD'] ?? '',
        ]),
        'database.default' => 'mysql',
    ]);
    DB::purge('mysql');
    try {
        DB::connection('mysql')->getPdo();
    } catch (\Throwable $e) {
        $this->markTestSkipped('MySQL local no disponible');
    }
    DB::beginTransaction();
    $this->withoutVite();
});

afterEach(function () {
    if (DB::transactionLevel() > 0) {
        DB::rollBack();
    }
});

/** Pantallas GET del menú original de Planeaciones y sus listados. */
const PANTALLAS_PLANEACIONES = [
    'catalogos' => ['/plan-productos', '/ejes', '/factores', '/plan-estrategia', '/plan-reticulas', '/dias_vacaciones',
        '/plan-dias-no-laborale'],
    'docente' => ['/vista_docentes'],
];

/** Altas y ediciones que ya no son páginas: redirigen al listado y abren su modal. */
const MODALES_PLANEACIONES = [
    '/ejes/create' => ['/ejes', 'modal-eje'],
    '/factores/create' => ['/factores', 'modal-factor'],
    '/fecha_calificacion/create' => ['/dias_vacaciones', 'open_modal_calificacion'],
    '/plan-productos/create' => ['/plan-productos', 'myModal'],
    '/plan-estrategia/create' => ['/plan-estrategia', 'open_modal_estrategia'],
    '/dias_vacaciones/create' => ['/dias_vacaciones', 'open_modal_vacaciones'],
    '/plan-dias-no-laborale/create' => ['/dias_vacaciones', 'open_modal_laborale'],
];

function entrarComoPlaneaciones($prueba, string $email): void
{
    if (! DB::table('users')->where('email', $email)->exists()) {
        $prueba->markTestSkipped("No existe $email en la base local");
    }
    $prueba->post('/login', ['email' => $email, 'password' => \Database\Seeders\UsersSeeder::PASSWORD_PRUEBA]);
    $prueba->get('/home');
}

function abrirPantallasPlaneaciones($prueba, array $urls): array
{
    $estados = [];
    foreach ($urls as $url) {
        $respuesta = $prueba->get($url);
        $e = $respuesta->exception;
        $estados[$url] = $respuesta->getStatusCode() . ($respuesta->getStatusCode() >= 500 && $e
            ? ' ' . class_basename($e) . ': ' . mb_substr($e->getMessage(), 0, 200) : '');
        if ($respuesta->getStatusCode() === 200 && ! str_contains($respuesta->getContent(), 'data-modulo-planeaciones')) {
            $estados[$url] = '200 fuera del panel';
        }
    }

    return $estados;
}

it('los permisos de spatie se resuelven con los roles de la sesión', function () {
    session(['profesor_conact' => true]);
    expect(PermisoModulos::permite('Planeacion Ver Planeacion'))->toBeTrue()
        ->and(PermisoModulos::permite('crear-Plan_Encabezado'))->toBeTrue()
        ->and(PermisoModulos::permite('Planeacion Crear Ejes'))->toBeFalse()
        ->and(PermisoModulos::permite('Planeacion Ver Fechas'))->toBeFalse();

    session()->flush();
    session(['jefe_division' => true]);
    expect(PermisoModulos::permite('Planeacion Crear Ejes'))->toBeTrue();

    session()->flush();
    expect(PermisoModulos::permite('Planeacion Ver Planeacion'))->toBeFalse();
});

it('el jefe de división abre todas las pantallas sin error', function () {
    entrarComoPlaneaciones($this, 'jefe.division@example.com');
    $estados = abrirPantallasPlaneaciones($this, array_merge(...array_values(PANTALLAS_PLANEACIONES)));

    expect(array_filter($estados, fn ($e) => $e !== '200'))->toBe([]);
});

it('las altas de ejes y factores abren su modal en el listado', function () {
    entrarComoPlaneaciones($this, 'jefe.division@example.com');

    $this->get('/fecha_calificacion')->assertRedirect('/dias_vacaciones');
    $idPase = DB::table('plan_pase_cal')->value('id_pase');
    if ($idPase) {
        $this->get("/fecha_calificacion/$idPase/edit")->assertRedirect('/dias_vacaciones')
            ->assertSessionHas('abrir_modal', 'open_modal_editCalificaciones'.$idPase);
    }

    foreach (MODALES_PLANEACIONES as $url => [$listado, $modal]) {
        $this->get($url)->assertRedirect($listado)->assertSessionHas('abrir_modal', $modal);
        $this->get($listado)->assertOk()->assertSee('id="'.$modal.'"', false);
    }
});

it('un estudiante no entra a ninguna pantalla de Planeaciones', function () {
    entrarComoPlaneaciones($this, 'alumno01@example.com');

    expect(abrirPantallasPlaneaciones($this, ['/vista_docentes', '/plan-temarios', '/plan_proyecto_practicas', '/plan-productos']))
        ->each->toBe('403');
});

it('las fechas de Fechas disponibles se validan antes de guardarse', function () {
    entrarComoPlaneaciones($this, 'jefe.division@example.com');
    $periodo = DB::table('gnral_periodos')->value('id_periodo');
    $antes = [DB::table('plan_pase_cal')->count(), DB::table('plan_dias_vacaciones')->count()];

    // fin antes del inicio
    $this->from('/dias_vacaciones')->post('/fecha_calificacion', ['f_inicio' => '2026-05-10', 'f_final' => '2026-05-01',
        'id_periodo' => $periodo, '_modal' => 'open_modal_calificacion'])
        ->assertRedirect('/dias_vacaciones')->assertSessionHasErrors('f_final');
    // vacío
    $this->from('/dias_vacaciones')->post('/dias_vacaciones', [])
        ->assertRedirect('/dias_vacaciones')->assertSessionHasErrors(['f_inicio', 'f_final', 'id_periodo']);

    expect([DB::table('plan_pase_cal')->count(), DB::table('plan_dias_vacaciones')->count()])->toBe($antes);

    // con el error, la pantalla vuelve a la pestaña de calificación y abre su modal
    $this->withSession(['errors' => (new \Illuminate\Support\ViewErrorBag)->put('default', new \Illuminate\Support\MessageBag(['f_final' => 'x'])),
        '_old_input' => ['_modal' => 'open_modal_calificacion']])
        ->get('/dias_vacaciones')->assertOk()->assertSee('"open_modal_calificacion"', false);
});

it('el docente entra a Planear pero no a los catálogos', function () {
    entrarComoPlaneaciones($this, 'docente01@example.com');

    expect(abrirPantallasPlaneaciones($this, PANTALLAS_PLANEACIONES['docente']))->each->toBe('200')
        ->and(abrirPantallasPlaneaciones($this, PANTALLAS_PLANEACIONES['catalogos']))->toBe(array_fill_keys(PANTALLAS_PLANEACIONES['catalogos'], '403'))
        ->and(abrirPantallasPlaneaciones($this, array_keys(MODALES_PLANEACIONES)))->toBe(array_fill_keys(array_keys(MODALES_PLANEACIONES), '403'));
});
