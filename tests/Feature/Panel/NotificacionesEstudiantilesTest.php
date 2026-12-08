<?php

use App\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

beforeEach(function (): void {
    $conexion = DB::connection();
    if ($conexion->getDriverName() !== 'sqlite' || $conexion->getDatabaseName() !== ':memory:'
        || DB::selectOne('PRAGMA database_list')->file !== '') {
        throw new RuntimeException('Esta prueba requiere SQLite en memoria.');
    }

    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-06-10 12:00:00', 'America/Mexico_City'));
    DB::unprepared(<<<'SQL'
        CREATE TABLE gnral_periodos (id_periodo INTEGER PRIMARY KEY, periodo TEXT, fecha_inicio TEXT, fecha_termino TEXT);
        CREATE TABLE gnral_carreras (id_carrera INTEGER PRIMARY KEY, nombre TEXT);
        CREATE TABLE gnral_semestres (id_semestre INTEGER PRIMARY KEY, descripcion TEXT);
        CREATE TABLE gnral_alumnos (id_alumno INTEGER PRIMARY KEY, id_usuario INTEGER, id_carrera INTEGER, id_semestre INTEGER,
            cuenta TEXT COLLATE NOCASE, nombre TEXT, apaterno TEXT, amaterno TEXT);
        CREATE TABLE men (id INTEGER, des TEXT);
        CREATE TABLE beca_periodo (id_beca_periodo INTEGER PRIMARY KEY, id_periodo INTEGER, fecha_inicial TEXT, fecha_final TEXT);
        CREATE TABLE beca_vulnerabilidad (id_alumno INTEGER, id_estado INTEGER, id_periodo INTEGER);
        CREATE TABLE beca_autorizar (id_autorizar INTEGER PRIMARY KEY, id_alumno INTEGER, id_periodo INTEGER, id_estado INTEGER, fecha TEXT);
        CREATE TABLE eva_validacion_de_cargas (id_alumno INTEGER, id_periodo INTEGER, estado_validacion INTEGER, descripcion TEXT);
        CREATE TABLE eva_semestre_alumno (id_alumno INTEGER, id_periodo INTEGER, id_semestre INTEGER);
        CREATE TABLE eva_carga_academica (id_carga_academica INTEGER PRIMARY KEY, id_alumno INTEGER, id_periodo INTEGER,
            id_materia INTEGER, id_status_materia INTEGER, id_tipo_curso INTEGER, grupo INTEGER);
        CREATE TABLE eva_status_materia (id_status_materia INTEGER PRIMARY KEY, nombre_status TEXT);
        CREATE TABLE eva_tipo_curso (id_tipo_curso INTEGER PRIMARY KEY, nombre_curso TEXT);
        CREATE TABLE gnral_grupos (id_grupo INTEGER PRIMARY KEY);
        CREATE TABLE gnral_materias (id_materia INTEGER PRIMARY KEY, nombre TEXT, unidades INTEGER, id_semestre INTEGER, creditos INTEGER);
        CREATE TABLE cal_evaluaciones (id_evaluacion INTEGER PRIMARY KEY, id_carga_academica INTEGER, id_unidad INTEGER, calificacion INTEGER, esc INTEGER);
        CREATE TABLE cal_servicio_social (calificacion INTEGER, id_alumno INTEGER);
        CREATE TABLE adeudo_departamento (id_adeudo_departamento INTEGER PRIMARY KEY, id_alumno INTEGER, id_periodo INTEGER);
        CREATE TABLE adeudo_carrera (id_adeudo_carrera INTEGER PRIMARY KEY, id_alumno INTEGER, id_periodo INTEGER);

        INSERT INTO gnral_periodos VALUES
          (29,'Periodo anterior','2025-08-01','2025-12-31'), (30,'Periodo vigente','2026-01-01','2026-07-31');
        INSERT INTO gnral_carreras VALUES (21,'Programa de prueba');
        INSERT INTO gnral_semestres VALUES (7,'Séptimo');
        INSERT INTO gnral_alumnos VALUES
          (101,11,21,7,'FICTICIO-A','Alumna A','Prueba','Sintética'),
          (102,12,21,7,'FICTICIO-B','Alumno B','Prueba','Sintético');
        INSERT INTO men VALUES (1,'Aviso general de prueba'), (2,'Otro registro');
        INSERT INTO beca_periodo VALUES (1,30,'2026-06-01','2026-06-30'), (2,29,'2025-12-01','2025-12-30');
        INSERT INTO eva_validacion_de_cargas VALUES (101,30,2,NULL), (102,30,8,NULL);
        INSERT INTO eva_semestre_alumno VALUES (101,30,7), (102,30,7);
        INSERT INTO eva_carga_academica VALUES (111,101,30,2,1,1,1), (112,102,30,2,1,1,1);
        INSERT INTO eva_status_materia VALUES (1,'Activa');
        INSERT INTO eva_tipo_curso VALUES (1,'Ordinario');
        INSERT INTO gnral_grupos VALUES (1);
        INSERT INTO gnral_materias VALUES (2,'Materia de prueba',2,7,5);
        INSERT INTO cal_evaluaciones VALUES (1,111,1,98,0), (2,111,2,96,0), (3,112,1,98,0), (4,112,2,96,0);
        SQL);
});

function actorNotificaciones(int $id, int $rol = 1): User
{
    return (new User())->forceFill(['id' => $id, 'tipo_usuario' => $rol, 'name' => 'Cuenta sintética']);
}

function sesionNotificaciones(int $id = 11, int $periodo = 30): array
{
    return [
        'palumno' => true,
        'usuario_alumno' => $id,
        'usuario' => $id === 11 ? 'FICTICIO-A' : 'FICTICIO-B',
        'periodo_actual' => $periodo,
    ];
}

function activarProveedoresNotificaciones(string ...$proveedores): void
{
    foreach ($proveedores as $proveedor) {
        config(['notificaciones_estudiantiles.proveedores.'.$proveedor => true]);
    }
}

test('los proveedores inactivos no consultan sus fuentes y el piloto no se habilita en producción', function () {
    config(['notificaciones_estudiantiles.proveedores' => ['institucional' => false, 'becas' => false, 'carga_academica' => false]]);
    $consultas = [];
    DB::listen(function (QueryExecuted $consulta) use (&$consultas) {
        $consultas[] = $consulta->sql;
    });
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('estado', 'disponible')
        ->assertJsonPath('total_vigentes', 0)->assertJsonCount(0, 'avisos');
    expect($consultas)->toHaveCount(1);

    activarProveedoresNotificaciones('institucional', 'becas', 'carga_academica');
    $this->app->instance('env', 'production');
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonCount(0, 'avisos');
    expect($consultas)->toHaveCount(2);
});

test('invitados, personal y fichas ambiguas no reciben avisos', function () {
    activarProveedoresNotificaciones('institucional');
    $this->getJson('/panel/notificaciones')->assertUnauthorized()->assertHeaderContains('Cache-Control', 'no-store')->assertJsonMissingPath('avisos');
    $this->actingAs(actorNotificaciones(21, 2))->withSession(sesionNotificaciones())
        ->getJson('/panel/notificaciones')->assertForbidden()->assertHeaderContains('Cache-Control', 'no-store')->assertJsonMissingPath('avisos');
    DB::table('gnral_alumnos')->insert(['id_alumno' => 103, 'id_usuario' => 11, 'id_carrera' => 21]);
    $this->actingAs(actorNotificaciones(11))->getJson('/panel/notificaciones')
        ->assertForbidden()->assertJsonMissingPath('ambito');
});

test('identidad estable y aislada al cambiar de cuenta sin reutilizar su contexto', function () {
    activarProveedoresNotificaciones('institucional', 'becas', 'carga_academica');
    DB::table('beca_autorizar')->insert([
        ['id_autorizar' => 501, 'id_alumno' => 101, 'id_periodo' => 30, 'id_estado' => 3, 'fecha' => '10/06/2026'],
        ['id_autorizar' => 502, 'id_alumno' => 102, 'id_periodo' => 30, 'id_estado' => 5, 'fecha' => '10/06/2026'],
    ]);

    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    $primera = $this->getJson('/panel/notificaciones?id_alumno=102&id_periodo=29');
    $primera->assertOk()->assertJsonPath('total_vigentes', 3)
        ->assertJsonPath('avisos.0.mensaje', 'Tu solicitud de estímulo está en revisión.')
        ->assertJsonPath('avisos.0.destino', '/beca_estimulo')
        ->assertJsonPath('avisos.0.fecha', null)->assertJsonPath('avisos.0.semantica_fecha', null)
        ->assertJsonPath('avisos.1.destino', '/checar_carga')
        ->assertDontSee('FICTICIO-A')->assertDontSee('Alumna A')->assertDontSee('10/06/2026')
        ->assertDontSee('autorización definitiva');
    expect($primera->headers->get('Cache-Control'))->toContain('private', 'no-store');
    expect($primera->json('avisos.0.id'))->toMatch('/\A[a-f0-9]{64}\z/');
    $this->getJson('/panel/notificaciones')->assertExactJson($primera->json());

    $this->actingAs(actorNotificaciones(12))->getJson('/panel/notificaciones')
        ->assertForbidden()->assertHeaderContains('Cache-Control', 'no-store')->assertJsonMissingPath('avisos');
    $segunda = $this->withSession(sesionNotificaciones(12))->getJson('/panel/notificaciones');
    $segunda->assertOk()->assertJsonPath('avisos.0.mensaje', 'Tu solicitud de estímulo tiene autorización definitiva.')
        ->assertDontSee('en revisión');
    expect($segunda->json('ambito'))->not->toBe($primera->json('ambito'));
    expect(array_intersect(array_column($primera->json('avisos'), 'id'), array_column($segunda->json('avisos'), 'id')))->toBe([]);
});

test('actualizar el contenido institucional cambia la versión y conserva la identidad opaca', function () {
    activarProveedoresNotificaciones('institucional');
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    $primero = $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('total_vigentes', 1)->json('avisos.0');
    DB::table('men')->where('id', 1)->update(['des' => 'Segundo texto de prueba']);
    $segundo = $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('avisos.0.mensaje', 'Segundo texto de prueba')
        ->assertJsonPath('avisos.0.fecha', null)->assertJsonPath('avisos.0.destino', null)->json('avisos.0');
    expect($segundo['id'])->toBe($primero['id'])->and($segundo['version'])->not->toBe($primero['version']);
    DB::table('men')->insert(['id' => 1, 'des' => 'Fila ambigua']);
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('total_vigentes', 0);
});

test('las modalidades autorizadas de carga son estados actuales vigentes', function (int $estado) {
    activarProveedoresNotificaciones('carga_academica');
    DB::table('eva_validacion_de_cargas')->where('id_alumno', 101)->update(['estado_validacion' => $estado]);
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('total_vigentes', 1)
        ->assertJsonPath('avisos.0.titulo', 'Carga académica autorizada')
        ->assertJsonPath('avisos.0.tipo', 'estado_actual')->assertJsonPath('avisos.0.fecha', null)
        ->assertJsonPath('avisos.0.destino', '/checar_carga');
})->with([2, 8, 9]);

test('una observación sólo es accionable con bandera y evidencia sin confundir el permiso', function () {
    activarProveedoresNotificaciones('carga_academica');
    $fila = DB::table('eva_validacion_de_cargas')->where('id_alumno', 101);
    $fila->update(['estado_validacion' => 3, 'descripcion' => 'Nota privada de prueba']);
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonCount(0, 'avisos');

    config(['notificaciones_estudiantiles.observaciones_carga' => true]);
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('avisos.0.tipo', 'pendiente')
        ->assertJsonPath('avisos.0.accionable', true)->assertDontSee('Nota privada');
    foreach (['  permiso de modificar  ', null] as $descripcion) {
        $fila->update(['descripcion' => $descripcion]);
        $this->getJson('/panel/notificaciones')->assertOk()->assertJsonCount(0, 'avisos');
    }
});

test('cargas contradictorias, relaciones ausentes y cuentas ambiguas se omiten', function () {
    activarProveedoresNotificaciones('carga_academica');
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    DB::table('eva_validacion_de_cargas')->insert(['id_alumno' => 101, 'id_periodo' => 30, 'estado_validacion' => 3]);
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonCount(0, 'avisos');
    DB::table('eva_validacion_de_cargas')->where('estado_validacion', 3)->delete();
    DB::table('gnral_alumnos')->where('id_alumno', 102)->update(['cuenta' => 'ficticio-a']);
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonCount(0, 'avisos');
    DB::table('gnral_alumnos')->where('id_alumno', 102)->update(['cuenta' => 'FICTICIO-B']);
    DB::table('eva_carga_academica')->where('id_alumno', 101)->delete();
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonCount(0, 'avisos');
});

test('periodos históricos o superpuestos omiten los avisos académicos sin afectar al aviso general', function () {
    activarProveedoresNotificaciones('institucional', 'becas', 'carga_academica');
    DB::table('beca_autorizar')->insert(['id_autorizar' => 501, 'id_alumno' => 101, 'id_periodo' => 29, 'id_estado' => 5]);
    DB::table('eva_validacion_de_cargas')->insert(['id_alumno' => 101, 'id_periodo' => 29, 'estado_validacion' => 2]);
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones(periodo: 29));
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('total_vigentes', 1)
        ->assertJsonPath('avisos.0.categoria', 'institucional');
    DB::table('gnral_periodos')->where('id_periodo', 29)->update(['fecha_termino' => '2026-06-30']);
    $this->withSession(sesionNotificaciones())->getJson('/panel/notificaciones')
        ->assertOk()->assertJsonPath('total_vigentes', 1);
});

test('becas sólo muestra una convocatoria abierta con elegibilidad verificada y los tres proveedores consultan mediante SELECT', function () {
    activarProveedoresNotificaciones('becas', 'carga_academica', 'institucional');
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('total_vigentes', 2);
    DB::table('beca_vulnerabilidad')->insert(['id_alumno' => 101, 'id_periodo' => 30, 'id_estado' => 3]);
    $consultas = [];
    DB::listen(function (QueryExecuted $consulta) use (&$consultas) {
        $consultas[] = $consulta->sql;
    });
    $respuesta = $this->getJson('/panel/notificaciones');
    $respuesta->assertOk()->assertJsonPath('total_vigentes', 3)->assertJsonPath('avisos.0.tipo', 'pendiente')
        ->assertJsonPath('avisos.0.fecha', '2026-06-01')->assertJsonPath('avisos.0.semantica_fecha', 'inicio_programado')
        ->assertJsonPath('avisos.0.vigencia.hasta', '2026-06-30')->assertDontSee('promedio')->assertDontSee('vulnerabilidad');
    expect($consultas)->not->toBeEmpty();
    foreach ($consultas as $sql) {
        expect(trim($sql))->toMatch('/\Aselect\b/i')->not->toMatch('/\bfor\s+update\b/i');
    }
    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-07-01 12:00:00', 'America/Mexico_City'));
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('total_vigentes', 2)->assertJsonMissing(['categoria' => 'becas']);
});

test('un cambio de estado de beca preserva el aviso y suprime duplicados de origen', function () {
    activarProveedoresNotificaciones('becas');
    DB::table('beca_autorizar')->insert(['id_autorizar' => 501, 'id_alumno' => 101, 'id_periodo' => 30, 'id_estado' => 1]);
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    $original = $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('total_vigentes', 1)->json('avisos.0');
    foreach ([3 => 'en revisión', 4 => 'fue rechazada', 5 => 'autorización definitiva'] as $estado => $texto) {
        DB::table('beca_autorizar')->where('id_autorizar', 501)->update(['id_estado' => $estado]);
        $actual = $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('avisos.0.fecha', null)->json('avisos.0');
        expect($actual['id'])->toBe($original['id'])->and($actual['version'])->not->toBe($original['version']);
        expect($actual['mensaje'])->toContain($texto);
    }
    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-07-01 12:00:00', 'America/Mexico_City'));
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('total_vigentes', 1);
    DB::table('beca_autorizar')->insert(['id_autorizar' => 502, 'id_alumno' => 101, 'id_periodo' => 30, 'id_estado' => 5]);
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonCount(0, 'avisos');
});

test('la caída de una fuente conserva las demás y sólo registra metadatos técnicos', function () {
    activarProveedoresNotificaciones('institucional', 'carga_academica');
    Log::spy();
    DB::unprepared('DROP TABLE men');
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('estado', 'parcial')
        ->assertJsonPath('total_vigentes', 1)->assertJsonPath('avisos.0.categoria', 'carga_academica')
        ->assertDontSee('SQLSTATE');
    Log::shouldHaveReceived('warning')->with('No se pudo consultar una fuente de notificaciones estudiantiles.', [
        'fuente' => 'institucional',
        'tipo' => QueryException::class,
    ])->once();
});

test('una fuente académica caída deja vigente el aviso general y una ficha caída no entrega datos', function () {
    activarProveedoresNotificaciones('institucional', 'becas', 'carga_academica');
    Log::spy();
    $this->actingAs(actorNotificaciones(11))->withSession(sesionNotificaciones());
    DB::unprepared('DROP TABLE gnral_periodos');
    $this->getJson('/panel/notificaciones')->assertOk()->assertJsonPath('estado', 'parcial')
        ->assertJsonPath('total_vigentes', 1)->assertJsonPath('avisos.0.categoria', 'institucional');
    Log::shouldHaveReceived('warning')->with('No se pudo consultar una fuente de notificaciones estudiantiles.', [
        'fuente' => 'periodo',
        'tipo' => QueryException::class,
    ])->once();

    DB::unprepared('DROP TABLE gnral_alumnos');
    $this->getJson('/panel/notificaciones')->assertStatus(503)->assertExactJson(['estado' => 'no_disponible']);
    Log::shouldHaveReceived('warning')->with('No se pudo resolver el contexto de notificaciones estudiantiles.', [
        'tipo' => QueryException::class,
    ])->once();
});
