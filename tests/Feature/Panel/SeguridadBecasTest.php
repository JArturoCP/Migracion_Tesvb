<?php

use App\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

beforeEach(function (): void {
    $this->withoutVite();
    $conexion = DB::connection();
    if ($conexion->getDriverName() !== 'sqlite' || $conexion->getDatabaseName() !== ':memory:'
        || DB::selectOne('PRAGMA database_list')->file !== '') {
        throw new RuntimeException('Las pruebas de becas requieren SQLite en memoria.');
    }

    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-06-10 12:00:00', 'America/Mexico_City'));
    DB::unprepared(<<<'SQL'
        CREATE TABLE gnral_periodos (id_periodo INTEGER PRIMARY KEY, periodo TEXT, fecha_inicio TEXT, fecha_termino TEXT);
        CREATE TABLE gnral_carreras (id_carrera INTEGER PRIMARY KEY, nombre TEXT, siglas TEXT);
        CREATE TABLE gnral_semestres (id_semestre INTEGER PRIMARY KEY, descripcion TEXT);
        CREATE TABLE gnral_alumnos (id_alumno INTEGER PRIMARY KEY, id_usuario INTEGER, id_carrera INTEGER, id_semestre INTEGER,
            cuenta TEXT, nombre TEXT, apaterno TEXT, amaterno TEXT, curp_al TEXT, correo_al TEXT);
        CREATE TABLE gnral_personales (id_personal INTEGER PRIMARY KEY, tipo_usuario INTEGER, id_departamento INTEGER);
        CREATE TABLE gnral_departamentos (id_departamento INTEGER PRIMARY KEY, nombre_departamento TEXT);
        CREATE TABLE gnral_unidad_administrativa (id_unidad_admin INTEGER PRIMARY KEY, nom_departamento TEXT);
        CREATE TABLE gnral_unidad_personal (id_personal INTEGER, id_unidad_admin INTEGER);
        CREATE TABLE exp_asigna_tutor (id_personal INTEGER, id_asigna_generacion INTEGER, deleted_at TEXT);
        CREATE TABLE exp_asigna_generacion (id_asigna_generacion INTEGER, id_jefe_periodo INTEGER, deleted_at TEXT);
        CREATE TABLE gnral_jefes_periodos (id_jefe_periodo INTEGER, id_periodo INTEGER);
        CREATE TABLE beca_periodo (id_beca_periodo INTEGER PRIMARY KEY, id_periodo INTEGER, fecha_inicial TEXT, fecha_final TEXT);
        CREATE TABLE beca_vulnerabilidad (id_alumno INTEGER, id_estado INTEGER, id_periodo INTEGER, fecha_registro TEXT);
        CREATE TABLE beca_autorizar (id_autorizar INTEGER PRIMARY KEY, id_alumno INTEGER, id_periodo INTEGER, id_descuento INTEGER,
            promedio REAL, id_estado INTEGER, id_semestre INTEGER, fecha TEXT);
        CREATE TABLE beca_descuento (id_descuento INTEGER PRIMARY KEY, descripcion TEXT);
        CREATE TABLE eva_validacion_de_cargas (id_alumno INTEGER, id_periodo INTEGER, estado_validacion INTEGER);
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
        CREATE TABLE etiqueta (id_etiqueta INTEGER PRIMARY KEY);

        INSERT INTO gnral_periodos VALUES (29,'Anterior','2025-08-01','2025-12-31'), (30,'Actual','2026-01-01','2026-06-30');
        INSERT INTO gnral_carreras VALUES (21,'Programa de prueba','TEST');
        INSERT INTO gnral_semestres VALUES (7,'Séptimo'), (8,'Octavo');
        INSERT INTO gnral_alumnos VALUES
          (101,11,21,7,'FICTICIO-A','Alumna A','Prueba','Sintética','CURP-FICTICIA-A','a@example.test'),
          (102,12,21,7,'FICTICIO-B','Alumno B','Prueba','Sintético','CURP-FICTICIA-B','b@example.test');
        INSERT INTO gnral_departamentos VALUES (5,'CONTROL ESCOLAR'), (4,'DESARROLLO ACADÉMICO');
        INSERT INTO gnral_personales VALUES (201,21,5), (202,22,4), (203,23,4);
        INSERT INTO gnral_unidad_administrativa VALUES (26,'Subdirección de Estudios Profesionales'), (5,'Desarrollo Académico');
        INSERT INTO gnral_unidad_personal VALUES (202,26), (203,5);
        INSERT INTO beca_periodo VALUES (1,30,'2026-06-01','2026-06-30'), (2,29,'2025-12-01','2025-12-30');
        INSERT INTO beca_descuento VALUES (1,'100 %'), (2,'50 % con sumativa'), (3,'50 %');
        INSERT INTO eva_validacion_de_cargas VALUES (101,30,2), (102,30,8);
        INSERT INTO eva_semestre_alumno VALUES (101,30,7), (102,30,7);
        INSERT INTO eva_carga_academica VALUES (111,101,30,2,1,1,1), (112,102,30,2,1,1,1);
        INSERT INTO eva_status_materia VALUES (1,'Activa');
        INSERT INTO eva_tipo_curso VALUES (1,'Ordinario');
        INSERT INTO gnral_grupos VALUES (1);
        INSERT INTO gnral_materias VALUES (2,'Materia de prueba',2,7,5);
        INSERT INTO cal_evaluaciones VALUES (1,111,1,98,0), (2,111,2,96,0), (3,112,1,98,1), (4,112,2,96,0);
        SQL);
    $this->withSession(['periodo_actual' => 30]);
});

function actorDeBecas(int $id, int $rol): User
{
    $actor = new User();
    $actor->forceFill(['id' => $id, 'tipo_usuario' => $rol, 'name' => 'Cuenta de prueba']);

    return $actor;
}

function solicitudDeBecas(int $id, int $alumno, int $estado, int $periodo = 30, float $promedio = 97): void
{
    DB::table('beca_autorizar')->insert([
        'id_autorizar' => $id, 'id_alumno' => $alumno, 'id_estado' => $estado, 'id_periodo' => $periodo,
        'id_descuento' => $alumno === 102 ? 2 : 1, 'id_semestre' => 7, 'promedio' => $promedio, 'fecha' => '10/06/2026',
    ]);
}

test('la sesión de alumno muestra exclusivamente su estado y ofrece el formulario modernizado', function () {
    $this->actingAs(actorDeBecas(11, 1));
    $this->withSession(['usuario_alumno' => 12]); // La autorización utiliza la identidad del guard.
    solicitudDeBecas(501, 101, 5);
    solicitudDeBecas(502, 102, 4);

    $this->get('/beca_estimulo')->assertOk()
        ->assertSee('Estímulo económico autorizado')
        ->assertSee('Tu solicitud de estímulo económico del 100 % ha sido autorizada.')
        ->assertDontSee('Tu solicitud fue rechazada')
        ->assertDontSee('Imprimir solicitud')
        ->assertDontSee('/beca_estimulo/academico_solicitud/');
    $this->actingAs(actorDeBecas(12, 1))->get('/beca_estimulo')
        ->assertOk()->assertSee('Tu solicitud fue rechazada')->assertDontSee('Imprimir solicitud');
});

test('el alta registra datos del expediente y hace idempotente la repetición legítima', function () {
    $this->actingAs(actorDeBecas(11, 1));
    $this->get('/beca_estimulo')->assertOk()->assertSee('form_enviar_encuesta');
    $this->post('/beca_estimulo/vulnerabilidad_registrar', ['pregunta1' => 1])->assertRedirect('/beca_estimulo');
    $this->post('/beca_estimulo/vulnerabilidad_registrar', ['pregunta1' => 1])->assertRedirect('/beca_estimulo');
    $this->post('/beca_estimulo/vulnerabilidad_registrar', ['pregunta1' => 2])->assertConflict();
    $this->assertDatabaseCount('beca_vulnerabilidad', 1);
    $this->get('/beca_estimulo')->assertOk()->assertSee('beca-calificaciones')->assertSee('id_semestre=');

    $this->post('/beca_estimulo/enviar_solicitud', ['id_semestre' => 7])->assertRedirect('/beca_estimulo');
    $this->post('/beca_estimulo/enviar_solicitud', ['id_semestre' => 7])->assertRedirect('/beca_estimulo');
    $this->assertDatabaseCount('beca_autorizar', 1);
    $this->assertDatabaseHas('beca_autorizar', [
        'id_alumno' => 101, 'id_periodo' => 30, 'id_semestre' => 7,
        'id_descuento' => 1, 'id_estado' => 1, 'promedio' => 97, 'fecha' => '10/06/2026',
    ]);
});

test('el contrato de alta descarta datos ajenos al formulario y rechaza semestres sin respaldo', function () {
    DB::table('beca_vulnerabilidad')->insert(['id_alumno' => 101, 'id_periodo' => 30, 'id_estado' => 3]);
    $this->actingAs(actorDeBecas(11, 1));
    foreach (['id_alumno' => 102, 'promedio' => 100, 'id_descuento' => 2, 'id_periodo' => 29] as $campo => $valor) {
        $this->postJson('/beca_estimulo/enviar_solicitud', ['id_semestre' => 7, $campo => $valor])
            ->assertUnprocessable()->assertJsonValidationErrors($campo);
    }
    $this->postJson('/beca_estimulo/enviar_solicitud', ['id_semestre' => 8])
        ->assertUnprocessable()->assertJsonValidationErrors('id_semestre');
    $this->assertDatabaseCount('beca_autorizar', 0);
});

test('la campaña cerrada y la ficha ambigua producen rechazo sin altas', function () {
    $this->actingAs(actorDeBecas(11, 1))->withSession(['periodo_actual' => 29]);
    $this->post('/beca_estimulo/vulnerabilidad_registrar', ['pregunta1' => 3])->assertConflict();
    $this->post('/beca_estimulo/enviar_solicitud', ['id_semestre' => 7])->assertConflict();
    $this->withSession(['periodo_actual' => 30]);
    DB::table('gnral_alumnos')->insert(['id_alumno' => 103, 'id_usuario' => 11, 'id_carrera' => 21]);
    $this->get('/beca_estimulo')->assertForbidden();
    $this->post('/beca_estimulo/vulnerabilidad_registrar', ['pregunta1' => 3])->assertForbidden();
    $this->assertDatabaseCount('beca_vulnerabilidad', 0);
    $this->assertDatabaseCount('beca_autorizar', 0);
});

test('cada bandeja y exportación exige su adscripción y la sesión invitada no entra', function () {
    $this->get('/beca_estimulo')->assertRedirect('/login');
    $this->get('/beca_estimulo/academico_solicitud/501')->assertRedirect('/login');

    $this->actingAs(actorDeBecas(23, 2))->withSession(['escolar' => true, 'id_unidad_admin' => 26]);
    $this->get('/beca_estimulo/escolares/autorizar')->assertForbidden();
    $this->get('/beca_estimulo/academico/autorizar')->assertForbidden();
    $this->get('/solicitud/exportar_beca_cien')->assertForbidden();
    $this->get('/solicitud/exportar_beca_cincuenta')->assertForbidden();

    $this->actingAs(actorDeBecas(21, 2));
    $this->get('/beca_estimulo/escolares/autorizar')->assertOk();
    $this->get('/beca_estimulo/academico/autorizar')->assertForbidden();
    $this->actingAs(actorDeBecas(22, 2));
    $this->get('/beca_estimulo/academico/autorizar')->assertOk();
    $this->get('/beca_estimulo/escolares/autorizar')->assertForbidden();
});

test('las transiciones son secuenciales, idempotentes y acotadas al periodo', function () {
    solicitudDeBecas(501, 101, 1);
    solicitudDeBecas(502, 102, 1, 29);
    DB::table('beca_vulnerabilidad')->insert(['id_alumno' => 101, 'id_periodo' => 30, 'id_estado' => 3]);

    $escolares = '/beca_estimulo/escolares/verificar_beca/';
    $profesionales = '/beca_estimulo/escolares/verificar_beca_profesionales/';
    $this->actingAs(actorDeBecas(22, 2))->post($profesionales.'501/1')->assertConflict();
    $this->actingAs(actorDeBecas(11, 1))->post($escolares.'501/1')->assertForbidden();
    $this->actingAs(actorDeBecas(21, 2))->post($escolares.'502/1')->assertNotFound();
    $this->post($escolares.'999/1')->assertNotFound();
    $this->post($escolares.'501/3')->assertNotFound();
    $this->post($escolares.'501/1')->assertRedirect('/beca_estimulo/escolares/autorizar');
    $this->post($escolares.'501/1')->assertRedirect('/beca_estimulo/escolares/autorizar');
    $this->post($escolares.'501/2')->assertConflict();
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 501, 'id_estado' => 3]);

    $this->actingAs(actorDeBecas(22, 2))->post($profesionales.'501/1')->assertRedirect('/beca_estimulo/academico/autorizar');
    $this->post($profesionales.'501/1')->assertRedirect();
    $this->post($profesionales.'501/2')->assertConflict();
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 501, 'id_estado' => 5]);
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 502, 'id_estado' => 1]);
});

test('la revisión automática distingue las solicitudes conciliadas de los valores por verificar', function () {
    solicitudDeBecas(501, 101, 1, promedio: 100);
    solicitudDeBecas(502, 102, 1);
    DB::table('beca_vulnerabilidad')->insert([
        ['id_alumno' => 101, 'id_periodo' => 30, 'id_estado' => 3],
        ['id_alumno' => 102, 'id_periodo' => 30, 'id_estado' => 3],
    ]);

    $this->actingAs(actorDeBecas(21, 2));
    $this->post('/beca_estimulo/escolares/verificar_beca/501/1')->assertConflict();
    $this->post('/beca_estimulo/escolares/auto_verificar')->assertRedirect()
        ->assertSessionHas('mensaje_auto', fn ($mensaje) => str_contains($mensaje, '1 por verificar'));
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 501, 'id_estado' => 1, 'promedio' => 100]);
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 502, 'id_estado' => 3]);
});

test('el documento definitivo es privado y acotado por propietario, estado y periodo', function () {
    solicitudDeBecas(501, 101, 5);
    solicitudDeBecas(502, 102, 3);

    $this->actingAs(actorDeBecas(12, 1));
    $this->get('/beca_estimulo/academico_solicitud/501')->assertNotFound();
    $this->get('/beca_estimulo/academico_solicitud/502')->assertNotFound();
    $this->actingAs(actorDeBecas(11, 1))->withSession(['periodo_actual' => 29]);
    $this->get('/beca_estimulo/academico_solicitud/501')->assertNotFound();

    $this->withSession(['periodo_actual' => 30]);
    $directorio = getcwd();
    chdir(public_path()); // Imágenes relativas del formato institucional.
    try {
        foreach ([actorDeBecas(11, 1), actorDeBecas(22, 2)] as $actor) {
            $pdf = $this->actingAs($actor)->get('/beca_estimulo/academico_solicitud/501');
            $pdf->assertOk()->assertHeader('Content-Type', 'application/pdf');
            expect($pdf->getContent())->toStartWith('%PDF-')
                ->and($pdf->headers->get('Cache-Control'))->toContain('no-store');
        }
    } finally {
        chdir($directorio);
    }
});

test('el alta requiere CSRF en la pila web', function () {
    $this->app->bind(ValidateCsrfToken::class, fn ($app) => new class($app, $app['encrypter']) extends ValidateCsrfToken
    {
        protected function runningUnitTests(): bool
        {
            return false;
        }
    });
    $this->actingAs(actorDeBecas(11, 1))->withSession(['_token' => 'token-sintetico']);
    $this->post('/beca_estimulo/vulnerabilidad_registrar', ['pregunta1' => 3])->assertStatus(419);
    $this->assertDatabaseCount('beca_vulnerabilidad', 0);
    $this->post('/beca_estimulo/vulnerabilidad_registrar', ['pregunta1' => 3, '_token' => 'token-sintetico'])
        ->assertRedirect('/beca_estimulo');
    $this->assertDatabaseCount('beca_vulnerabilidad', 1);
});

test('los rechazos se limitan a su etapa y la convocatoria cerrada deja intacta la solicitud', function () {
    solicitudDeBecas(501, 101, 1);
    solicitudDeBecas(502, 102, 3);

    $this->actingAs(actorDeBecas(21, 2))->post('/beca_estimulo/escolares/verificar_beca/501/2')->assertRedirect();
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 501, 'id_estado' => 2]);

    $this->actingAs(actorDeBecas(22, 2))->post('/beca_estimulo/escolares/verificar_beca_profesionales/502/2')->assertRedirect();
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 502, 'id_estado' => 4]);

    DB::table('beca_autorizar')->where('id_autorizar', 502)->update(['id_estado' => 3]);
    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-07-01 12:00:00', 'America/Mexico_City'));
    $this->post('/beca_estimulo/escolares/verificar_beca_profesionales/502/2')->assertConflict();
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 502, 'id_estado' => 3]);
});

test('una interrupción del lote revierte los cambios previos', function () {
    solicitudDeBecas(501, 101, 1);
    solicitudDeBecas(502, 102, 1);
    DB::table('beca_vulnerabilidad')->insert([
        ['id_alumno' => 101, 'id_periodo' => 30, 'id_estado' => 3],
        ['id_alumno' => 102, 'id_periodo' => 30, 'id_estado' => 3],
    ]);
    DB::unprepared("CREATE TRIGGER interrumpir_lote BEFORE UPDATE ON beca_autorizar WHEN OLD.id_autorizar = 502
        BEGIN SELECT RAISE(ABORT, 'Interrupción sintética'); END");

    $this->actingAs(actorDeBecas(21, 2))->post('/beca_estimulo/escolares/auto_verificar')->assertServerError();
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 501, 'id_estado' => 1]);
    $this->assertDatabaseHas('beca_autorizar', ['id_autorizar' => 502, 'id_estado' => 1]);
});

test('las exportaciones autorizadas aplican el periodo y la resolución definitiva', function () {
    config(['excel.temporary_files.local_path' => sys_get_temp_dir()]);
    solicitudDeBecas(501, 101, 5);
    solicitudDeBecas(502, 102, 3);
    solicitudDeBecas(503, 102, 5, 29);
    DB::table('beca_vulnerabilidad')->insert([
        ['id_alumno' => 101, 'id_periodo' => 30, 'id_estado' => 3],
        ['id_alumno' => 102, 'id_periodo' => 30, 'id_estado' => 3],
        ['id_alumno' => 102, 'id_periodo' => 29, 'id_estado' => 3],
    ]);

    $this->actingAs(actorDeBecas(22, 2));
    foreach (['cien', 'cincuenta'] as $tipo) {
        $respuesta = $this->get('/solicitud/exportar_beca_'.$tipo)->assertOk();
        expect($respuesta->headers->get('Cache-Control'))->toContain('no-store');
        $archivo = $respuesta->baseResponse->getFile()->getPathname();
        $zip = new ZipArchive();
        try {
            expect($zip->open($archivo))->toBeTrue();
            $texto = $zip->getFromName('xl/sharedStrings.xml');
            expect($texto)->toBeString()->not->toContain('FICTICIO-B');
            if ($tipo === 'cien') {
                expect($texto)->toContain('FICTICIO-A');
            } else {
                expect($texto)->not->toContain('FICTICIO-A');
            }
        } finally {
            $zip->close();
            @unlink($archivo);
        }
    }
});

test('una fecha cero no abre una convocatoria', function () {
    DB::table('beca_periodo')->where('id_periodo', 30)->update(['fecha_inicial' => '0000-00-00']);
    $this->actingAs(actorDeBecas(11, 1))->post('/beca_estimulo/vulnerabilidad_registrar', ['pregunta1' => 3])
        ->assertConflict();
    $this->assertDatabaseCount('beca_vulnerabilidad', 0);
});
