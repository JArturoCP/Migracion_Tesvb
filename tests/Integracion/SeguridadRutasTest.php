<?php

/*
 * Protecciones de las rutas contra la MySQL local (.env), dentro de una transacción que se revierte:
 * - las acciones que modifican datos solo aceptan POST (routes/web.php) y la lista de resources/js/rutas_post.js
 *   coincide con las rutas;
 * - los identificadores (id, id_*) que no son enteros se rechazan (ValidarIdsEnteros);
 * - las rutas GET que escriben no se atienden desde otro sitio ni en precargas (ProtegerGetQueEscribe);
 * - las tablas de usuarios de Centro de Cómputo se paginan en el servidor con los mismos conteos que antes.
 * Se omite si no hay MySQL.
 */

use App\Http\Middleware\ProtegerGetQueEscribe;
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

function entrarComo($prueba, string $email): void
{
    if (! DB::table('users')->where('email', $email)->exists()) {
        $prueba->markTestSkipped("No existe $email en la base local");
    }
    $prueba->post('/login', ['email' => $email, 'password' => \Database\Seeders\UsersSeeder::PASSWORD_PRUEBA]);
    $prueba->get('/home');
}

/** URIs de resources/js/rutas_post.js. */
function rutasPostJs(): array
{
    $js = file_get_contents(base_path('resources/js/rutas_post.js'));
    preg_match('/const RUTAS = \[(.*?)\];/s', $js, $m);
    preg_match_all("/'([^']+)'/", $m[1], $uris);

    return $uris[1];
}

it('las acciones de rutas_post.js solo aceptan POST', function () {
    $uris = rutasPostJs();
    expect($uris)->not->toBeEmpty();
    $porUri = [];
    foreach (Route::getRoutes() as $ruta) {
        $porUri[$ruta->uri()] = array_merge($porUri[$ruta->uri()] ?? [], $ruta->methods());
    }
    foreach ($uris as $uri) {
        expect($porUri)->toHaveKey($uri);
        expect($porUri[$uri])->toContain('POST')->not->toContain('GET');
    }
    // Ninguna sigue en la lista de GET protegidos.
    expect(array_intersect($uris, ProtegerGetQueEscribe::RUTAS))->toBe([]);
});

it('un GET a una acción responde 405 y no la ejecuta', function () {
    entrarComo($this, 'computo@example.com');
    $antes = DB::table('hrs_aulas')->pluck('comp', 'id_aula')->all();
    $id = array_key_first($antes) ?? 1;
    $this->get("/aulas/estados/$id")->assertStatus(405);
    expect(DB::table('hrs_aulas')->pluck('comp', 'id_aula')->all())->toBe($antes);
});

it('rechaza identificadores que no son enteros', function () {
    entrarComo($this, 'computo@example.com');
    $this->get('/plantilla/horario/abc')->assertNotFound();
    $this->get("/plantilla/horario/1'%20OR%20'1'='1")->assertNotFound();
});

it('las rutas GET que escriben no se atienden desde otro sitio ni en precargas', function () {
    entrarComo($this, 'directivo@example.com');
    $this->withHeaders(['Sec-Fetch-Site' => 'cross-site'])->get('/auditorias/informe/1')->assertForbidden();
    $this->withHeaders(['Sec-Fetch-Site' => 'same-origin', 'Sec-Purpose' => 'prefetch'])->get('/auditorias/informe/1')->assertForbidden();
    $this->withHeaders(['Referer' => 'https://otro.example/x'])->get('/auditorias/informe/1')->assertForbidden();
});

it('pagina en el servidor las tablas de usuarios de Centro de Cómputo', function (string $ruta, int $tipo, string $tabla, string $columna) {
    entrarComo($this, 'computo@example.com');
    $this->get($ruta)->assertOk()->assertSee('serverSide: true', false);

    // Conteo como lo hacía la versión anterior: una consulta por usuario.
    $registrados = 0;
    $usuarios = DB::table('users')->where('tipo_usuario', $tipo)->pluck('id');
    foreach ($usuarios as $id) {
        $registrados += DB::table($tabla)->where($columna, $id)->exists() ? 1 : 0;
    }

    $pedir = fn (string $cual, array $extra = []) => $this->getJson($ruta . '?' . http_build_query(array_merge([
        'draw' => 3, 'start' => 0, 'length' => 5, 'tabla' => $cual, 'search' => ['value' => ''],
        'columns' => [['data' => 'email', 'searchable' => 'true'], ['data' => 'estado', 'searchable' => 'true']],
        'order' => [['column' => 0, 'dir' => 'asc']],
    ], $extra)))->assertOk();

    $reg = $pedir('registrados')->json();
    $sin = $pedir('sin_registro')->json();
    expect($reg['draw'])->toBe(3)
        ->and($reg['recordsTotal'])->toBe($registrados)
        ->and($sin['recordsTotal'])->toBe(count($usuarios) - $registrados)
        ->and(count($reg['data']))->toBe(min(5, $registrados));
    if ($reg['data']) {
        expect(array_keys($reg['data'][0]))->toEqualCanonicalizing(['id', 'email', 'estado']);
        $correo = $reg['data'][0]['email'];
        $filtrado = $pedir('registrados', ['search' => ['value' => $correo]])->json();
        expect($filtrado['recordsFiltered'])->toBeGreaterThanOrEqual(1)
            ->and(collect($filtrado['data'])->pluck('email'))->toContain($correo);
    }
    // Un intento de inyección en la búsqueda o en el orden no altera la consulta.
    $raro = $pedir('registrados', ['search' => ['value' => "' OR 1=1 -- "], 'order' => [['column' => '0; DROP TABLE users', 'dir' => 'x']]])->json();
    expect($raro['recordsFiltered'])->toBe(0);
})->with([
    'estudiantes' => ['/centro_computo/ver_usuario_estudiante', 1, 'gnral_alumnos', 'id_usuario'],
    'personal' => ['/centro_computo/ver_usuario_personal_tesvb', 2, 'gnral_personales', 'tipo_usuario'],
    'facilitadores' => ['/centro_computo/ver_usuario_facilitadores', 3, 'in_profesores_ingles', 'id_tipo_usuario'],
]);
