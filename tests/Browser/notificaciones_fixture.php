<?php

declare(strict_types=1);

// Esta utilidad de navegador sólo se ejecuta por CLI y crea datos locales en memoria.
if (PHP_SAPI !== 'cli' || $argc !== 2 || ! is_dir($argv[1])) {
    exit("Uso: php tests/Browser/notificaciones_fixture.php <directorio-temporal-existente>\n");
}

$directorio = realpath($argv[1]);
$repositorio = dirname(__DIR__, 2);
$compiladas = $directorio.'/blade';
if (! is_dir($compiladas)) {
    mkdir($compiladas, 0700);
}

foreach ([
    'APP_ENV' => 'testing',
    'APP_KEY' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=',
    'APP_URL' => 'http://tesvb-4b2.test',
    'APP_CONFIG_CACHE' => $directorio.'/config-aislada.php',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DB_URL' => '',
    'SESSION_DRIVER' => 'array',
    'CACHE_STORE' => 'array',
    'MAIL_MAILER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'LOG_CHANNEL' => 'null',
    'VIEW_COMPILED_PATH' => $compiladas,
] as $clave => $valor) {
    $_ENV[$clave] = $_SERVER[$clave] = $valor;
}

require $repositorio.'/vendor/autoload.php';
$app = require $repositorio.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$conexion = \Illuminate\Support\Facades\DB::connection();
if (! $app->environment('testing') || $conexion->getDriverName() !== 'sqlite'
    || $conexion->getDatabaseName() !== ':memory:' || $conexion->selectOne('PRAGMA database_list')->file !== '') {
    throw new RuntimeException('La demostración requiere SQLite en memoria.');
}
\Illuminate\Support\Carbon::setTestNow(\Illuminate\Support\Carbon::parse('2026-06-10 12:00:00', 'America/Mexico_City'));

$conexion->unprepared(<<<'SQL'
    CREATE TABLE gnral_periodos (id_periodo INTEGER, periodo TEXT, fecha_inicio TEXT, fecha_termino TEXT);
    CREATE TABLE gnral_carreras (id_carrera INTEGER, nombre TEXT);
    CREATE TABLE gnral_semestres (id_semestre INTEGER, descripcion TEXT);
    CREATE TABLE gnral_alumnos (id_alumno INTEGER, id_usuario INTEGER, id_carrera INTEGER, id_semestre INTEGER,
        cuenta TEXT, nombre TEXT, apaterno TEXT, amaterno TEXT);
    CREATE TABLE men (id INTEGER, des TEXT);
    CREATE TABLE beca_periodo (id_beca_periodo INTEGER, id_periodo INTEGER, fecha_inicial TEXT, fecha_final TEXT);
    CREATE TABLE beca_autorizar (id_autorizar INTEGER, id_alumno INTEGER, id_periodo INTEGER, id_estado INTEGER);
    CREATE TABLE eva_validacion_de_cargas (id_alumno INTEGER, id_periodo INTEGER, estado_validacion INTEGER, descripcion TEXT);
    CREATE TABLE eva_carga_academica (id_alumno INTEGER, id_periodo INTEGER, id_status_materia INTEGER);
    INSERT INTO gnral_periodos VALUES (30,'Periodo de prueba','2026-01-01','2026-07-31');
    INSERT INTO gnral_carreras VALUES (21,'Programa de prueba');
    INSERT INTO gnral_semestres VALUES (7,'Séptimo');
    INSERT INTO gnral_alumnos VALUES
        (101,11,21,7,'FICTICIO-A','Alumna A','Prueba','Sintética'),
        (102,12,21,7,'FICTICIO-B','Alumno B','Prueba','Sintético');
    INSERT INTO men VALUES (1,'Aviso institucional de este entorno de demostración.');
    INSERT INTO beca_periodo VALUES (1,30,'2026-06-01','2026-06-30');
    INSERT INTO beca_autorizar VALUES (501,101,30,3), (502,102,30,5);
    INSERT INTO eva_validacion_de_cargas VALUES (101,30,2,NULL), (102,30,8,NULL);
    INSERT INTO eva_carga_academica VALUES (101,30,1), (102,30,1);
    SQL);

config(['notificaciones_estudiantiles.proveedores' => ['institucional' => true, 'becas' => true, 'carga_academica' => true]]);
app('url')->forceRootUrl('http://tesvb-4b2.test');

$manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true, flags: JSON_THROW_ON_ERROR);
$head = '<meta name="viewport" content="width=device-width,initial-scale=1">';
$head .= '<link rel="stylesheet" href="/build/'.$manifest['resources/css/marco.css']['file'].'">';
$head .= '<script type="module" src="/build/'.$manifest['resources/js/panel.js']['file'].'"></script>';
$head .= view('layouts.tipografia')->render();
$tema = view('partials.panel.tema_estudiantil', ['colorVistaPrevia' => '#28734b'])->render();
file_put_contents($directorio.'/4b2-colores.json', json_encode(array_column(config('tesvb_themes.careers'), 'primary'), JSON_THROW_ON_ERROR));

foreach (['a' => 11, 'b' => 12] as $letra => $id) {
    $actor = (new \App\User())->forceFill(['id' => $id, 'tipo_usuario' => 1, 'name' => 'Estudiante de prueba']);
    auth()->setUser($actor);
    $sesion = session()->driver();
    $sesion->put([
        'palumno' => true,
        'usuario_alumno' => $id,
        'usuario' => 'FICTICIO-'.strtoupper($letra),
        'periodo_actual' => 30,
        'nombre' => 'Estudiante de prueba',
        'nombre_periodo' => 'Periodo de prueba',
    ]);
    $solicitud = \Illuminate\Http\Request::create('/panel/notificaciones', server: ['HTTP_ACCEPT' => 'application/json']);
    $solicitud->setLaravelSession($sesion);
    $solicitud->setUserResolver(fn () => $actor);
    $respuesta = app()->call(app(\App\Http\Controllers\NotificacionesEstudiantilesController::class), ['request' => $solicitud]);
    if ($respuesta->getStatusCode() !== 200 || $respuesta->getData()->total_vigentes !== 3) {
        throw new RuntimeException('El piloto sintético no produjo los tres avisos esperados.');
    }
    file_put_contents($directorio.'/4b2-endpoint-'.$letra.'.json', $respuesta->getContent());

    $header = view('partials.panel.header', ['estudiante' => ['contexto' => true]])->render();
    $html = '<!doctype html><html lang="es"><head><meta charset="utf-8">'.$head.$tema.'</head>'
        .'<body x-data="{sidebarToggle:false, darkMode:false}" class="tw-modulo">'
        .$header.'<main id="main-content" style="padding:24px"><h1>Panel estudiantil de prueba</h1>'
        .'<button type="button" id="fuera">Área fuera del panel</button></main></body></html>';
    file_put_contents($directorio.'/4b2-alumno-'.$letra.'.html', $html);

    if ($letra === 'a') {
        config(['notificaciones_estudiantiles.previsualizar_institucional' => true]);
        $demo = view('partials.panel.header', ['estudiante' => ['contexto' => true]])->render();
        file_put_contents($directorio.'/4b2-alumno-demo.html', str_replace($header, $demo, $html));
        config(['notificaciones_estudiantiles.previsualizar_institucional' => false]);

        $proveedores = config('notificaciones_estudiantiles.proveedores');
        foreach (['consulta-inicial' => ['carga_academica' => true], 'apagados' => []] as $caso => $activos) {
            config(['notificaciones_estudiantiles.proveedores' => $activos]);
            $variante = view('partials.panel.header', ['estudiante' => ['contexto' => true]])->render();
            file_put_contents($directorio.'/4b2-alumno-'.$caso.'.html', str_replace($header, $variante, $html));
        }
        config(['notificaciones_estudiantiles.proveedores' => $proveedores]);
    }
}
