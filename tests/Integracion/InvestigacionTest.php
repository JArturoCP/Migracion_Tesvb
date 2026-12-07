<?php

/*
 * Investigación (integrado desde NuevosModulosTesvb) contra la MySQL local (.env), dentro de una transacción
 * que se revierte: el docente entra a sus pantallas (protocolos, evaluaciones, convocatoria) pero no a los
 * catálogos; el jefe de división entra a todo; ninguna pantalla responde 500 y todas se abren dentro del panel.
 * Se omite si no hay MySQL.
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

/** Pantallas GET del menú original de Investigación. */
const PANTALLAS_INVESTIGACION = [
    'catalogos' => ['/investigacion-jd-asignacionprot', '/investigacion-jd-horasPro', '/investigacion/asignacion-evaluaciones',
        '/periodos-informes', '/preguntas-informe', '/investigacion-jd-productose', '/investigacion-jd-aspecto',
        '/investigacion-jd-valor', '/investigacion-jd-resultado', '/investigacion-jd-linea', '/investigacion-jd-comite',
        '/investigacion-jd-convenios', '/resumen-protocolos'],
    'docente' => ['/investigacion-g-protocolo', '/investigacion-r-evaluacionprot', '/investigacion/asignacion-evaluaciones/evaluacion',
        '/investigacion-resultados-informe', '/investigacion-g-convocatoria'],
];

/** Altas y ediciones que ya no son páginas: redirigen al listado y abren su modal (o a su pantalla). */
const REDIRECCIONES_INVESTIGACION = [
    '/preguntas-informe/create' => ['/preguntas-informe', 'preguntas'],
    '/investigacion-g-actividad/create' => ['/investigacion-g-protocolo', null],
];

function entrarComoInvestigacion($prueba, string $email): void
{
    if (! DB::table('users')->where('email', $email)->exists()) {
        $prueba->markTestSkipped("No existe $email en la base local");
    }
    $prueba->post('/login', ['email' => $email, 'password' => \Database\Seeders\UsersSeeder::PASSWORD_PRUEBA]);
    $prueba->get('/home');
}

function abrirPantallasInvestigacion($prueba, array $urls): array
{
    $estados = [];
    foreach ($urls as $url) {
        $respuesta = $prueba->get($url);
        $e = $respuesta->exception;
        $estados[$url] = $respuesta->getStatusCode() . ($respuesta->getStatusCode() >= 500 && $e
            ? ' ' . class_basename($e) . ': ' . mb_substr($e->getMessage(), 0, 200) : '');
        if ($respuesta->getStatusCode() === 200 && ! str_contains($respuesta->getContent(), 'data-modulo-investigacion')) {
            $estados[$url] = '200 fuera del panel';
        }
    }

    return $estados;
}

it('los permisos de investigación se resuelven con los roles de la sesión', function () {
    session(['profesor_conact' => true]);
    expect(PermisoModulos::permite('Investigacion Ver Protocolo'))->toBeTrue()
        ->and(PermisoModulos::permite('Investigacion Ver Convocatoria'))->toBeTrue()
        ->and(PermisoModulos::permite('Investigacion Administrar Catalogos'))->toBeFalse()
        ->and(PermisoModulos::permite('Investigacion Ver Linea'))->toBeFalse();

    session()->flush();
    session(['jefe_division' => true]);
    expect(PermisoModulos::permite('Investigacion Administrar Catalogos'))->toBeTrue();
});

it('el jefe de división abre todas las pantallas de investigación sin error', function () {
    entrarComoInvestigacion($this, 'jefe.division@example.com');
    $estados = abrirPantallasInvestigacion($this, array_merge(...array_values(PANTALLAS_INVESTIGACION)));

    expect(array_filter($estados, fn ($e) => $e !== '200'))->toBe([]);
});

it('las rutas viejas de alta llevan al listado con su modal', function () {
    entrarComoInvestigacion($this, 'jefe.division@example.com');

    foreach (REDIRECCIONES_INVESTIGACION as $url => [$destino, $modal]) {
        $respuesta = $this->get($url)->assertRedirect($destino);
        if ($modal) {
            $respuesta->assertSessionHas('abrir_modal', $modal);
            $this->get($destino)->assertOk()->assertSee('id="'.$modal.'"', false);
        }
    }
});

it('un estudiante no entra a investigación (evidencias, investigadores externos ni PDF)', function () {
    entrarComoInvestigacion($this, 'alumno01@example.com');

    foreach (['/investigacion-g-protocolo', '/investigacion-jd-evidencia', '/investigacion-g-investigador-e', '/generarpdf/pdfinforme/1'] as $url) {
        expect($this->get($url)->getStatusCode())->toBe(403, $url);
    }
});

it('el docente entra a sus pantallas de investigación pero no a los catálogos', function () {
    entrarComoInvestigacion($this, 'docente01@example.com');

    expect(array_filter(abrirPantallasInvestigacion($this, PANTALLAS_INVESTIGACION['docente']), fn ($e) => $e !== '200'))->toBe([])
        ->and(abrirPantallasInvestigacion($this, PANTALLAS_INVESTIGACION['catalogos']))
        ->toBe(array_fill_keys(PANTALLAS_INVESTIGACION['catalogos'], '403'));
});
