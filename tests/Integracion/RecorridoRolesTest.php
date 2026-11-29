<?php

/*
 * Recorrido por rol contra la MySQL local (.env), dentro de una transacción que se revierte.
 * Cada cuenta de prueba entra, pasa por /home (que deja el rol en la sesión) y abre las pantallas que
 * respondían 200 en el recorrido del sistema (tests/Fixtures/paginas_por_rol.json): ninguna debe
 * responder 500. Se omiten las rutas GET que escriben (ProtegerGetQueEscribe::RUTAS) y las que generan PDF
 * o terminan con exit. Se omite si no hay MySQL.
 */

use App\Http\Middleware\ProtegerGetQueEscribe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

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

function paginasPorRol(): array
{
    return json_decode(file_get_contents(__DIR__ . '/../Fixtures/paginas_por_rol.json'), true);
}

/**
 * La URL no se abre dentro de la prueba: es una ruta GET que modifica datos, o su acción genera un PDF
 * o termina con exit/die (cortaría la ejecución de las pruebas).
 */
function rutaOmitida(string $url): bool
{
    try {
        $ruta = Route::getRoutes()->match(Request::create($url, 'GET'));
    } catch (\Throwable $e) {
        return false;
    }
    if (in_array($ruta->uri(), ProtegerGetQueEscribe::RUTAS, true)) {
        return true;
    }
    $accion = $ruta->getActionName();
    if (! str_contains($accion, '@')) {
        return false;
    }
    try {
        $metodo = new ReflectionMethod(...explode('@', $accion));
    } catch (\Throwable $e) {
        return false;
    }
    $lineas = file($metodo->getFileName());
    $cuerpo = implode('', array_slice($lineas, $metodo->getStartLine() - 1, $metodo->getEndLine() - $metodo->getStartLine() + 1));

    return (bool) preg_match('/->Output\s*\(|\bexit\b|\bdie\s*\(|PDF::|->stream\s*\(|->download\s*\(/i', $cuerpo);
}

dataset('cuentas_recorrido', array_keys(paginasPorRol()));

it('abre sin error 500 las pantallas de la cuenta', function (string $email) {
    if (! DB::table('users')->where('email', $email)->exists()) {
        $this->markTestSkipped("No existe $email en la base local");
    }
    $this->post('/login', ['email' => $email, 'password' => \Database\Seeders\UsersSeeder::PASSWORD_PRUEBA]);
    $this->get('/home');

    $fallas = [];
    foreach (paginasPorRol()[$email] as $url) {
        if (rutaOmitida($url)) {
            continue;
        }
        $_SERVER['REQUEST_URI'] = $url;
        $respuesta = $this->get($url);
        if ($respuesta->getStatusCode() >= 500) {
            $e = $respuesta->exception;
            $fallas[] = $url . ' → ' . $respuesta->getStatusCode() . ($e ? ': ' . class_basename($e) . ' ' . mb_substr($e->getMessage(), 0, 160) : '');
        }
    }

    expect($fallas)->toBe([], "Pantallas con error para $email:\n" . implode("\n", $fallas));
})->with('cuentas_recorrido');
