<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Support\EscenariosPanel;

it('conserva los estados de datos personales y las consultas de proyectos por carrera', function () {
    EscenariosPanel::crearEsquema();
    $this->withoutVite();
    $this->actingAs(EscenariosPanel::preparar('titulacion', []));

    Schema::create('ti_reg_datos_alum', function (Blueprint $tabla) {
        $tabla->increments('id_reg_dato_alum');
        foreach (['id_alumno', 'id_carrera', 'id_estado_enviado', 'id_opcion_titulacion', 'id_liberado_titulado', 'id_enviado_biblioteca'] as $campo) {
            $tabla->integer($campo);
        }
        foreach (['no_cuenta', 'nombre_al', 'apaterno', 'amaterno', 'correo_electronico', 'telefono', 'nom_proyecto'] as $campo) {
            $tabla->string($campo);
        }
        $tabla->dateTime('fecha_registro');
    });
    Schema::create('ti_opciones_titulacion', function (Blueprint $tabla) {
        $tabla->integer('id_opcion_titulacion');
        $tabla->string('opcion_titulacion');
    });
    Schema::create('ti_fecha_jurado_alumn', function (Blueprint $tabla) {
        $tabla->integer('id_alumno');
        $tabla->integer('asesor')->nullable();
        $tabla->integer('revisor')->nullable();
        $tabla->string('pdf_reporte_titulacion');
    });

    DB::table('gnral_carreras')->insert([
        ['id_carrera' => 21, 'nombre' => 'Carrera de prueba'],
        ['id_carrera' => 22, 'nombre' => 'Carrera sin registros'],
    ]);
    DB::table('ti_opciones_titulacion')->insert([
        ['id_opcion_titulacion' => 5, 'opcion_titulacion' => 'Tesis'],
        ['id_opcion_titulacion' => 7, 'opcion_titulacion' => 'Otra opción'],
    ]);

    foreach ([31 => 1, 32 => 2, 33 => 3, 34 => 4, 35 => 5, 36 => 5, 37 => 5, 38 => 4] as $id => $estado) {
        DB::table('ti_reg_datos_alum')->insert([
            'id_alumno' => $id, 'id_carrera' => 21, 'id_estado_enviado' => $estado,
            'id_opcion_titulacion' => $id === 38 ? 7 : 5,
            'id_liberado_titulado' => (int) ($id === 36), 'id_enviado_biblioteca' => (int) ($estado === 5 && $id !== 37),
            'no_cuenta' => 'DEMO'.$id, 'nombre_al' => 'Estudiante', 'apaterno' => 'De', 'amaterno' => 'Prueba',
            'correo_electronico' => 'alumno'.$id.'@example.test', 'telefono' => '0000000000',
            'nom_proyecto' => 'Proyecto de prueba '.$id, 'fecha_registro' => '2026-11-01 12:00:00',
        ]);
    }
    DB::table('ti_fecha_jurado_alumn')->insert(['id_alumno' => 35, 'pdf_reporte_titulacion' => 'proyecto-prueba.pdf']);
    $asesor = EscenariosPanel::ID_PERSONAL;
    $revisor = DB::table('gnral_personales')->insertGetId(['nombre' => 'Revisor de prueba']);
    $periodoCarrera = DB::table('gnral_periodo_carreras')->insertGetId(['id_periodo' => 10, 'id_carrera' => 21]);
    foreach ([$asesor, $revisor] as $personal) {
        DB::table('gnral_horarios')->insert(['id_personal' => $personal, 'id_periodo_carrera' => $periodoCarrera]);
    }
    DB::table('ti_fecha_jurado_alumn')->insert([
        'id_alumno' => 37, 'pdf_reporte_titulacion' => 'entrega-prueba.pdf', 'asesor' => $asesor, 'revisor' => $revisor,
    ]);
    $this->withSession(['periodotrabaja' => 10]);

    $base = '/titulacion/';
    $revision = $base.'carrera_alum_reg_datos/21';
    $modificacion = $base.'proceso_modificacion_datos_alumno/21';
    $entrega = $base.'faltante_datos_alumno/21';
    $autorizados = $base.'autorizados_datos_alumno/21';
    $proyectos = $base.'carrera_informacion/21';

    $this->get($base.'autorizar_datos_personales')->assertOk()->assertSee('data-panel-contenido', false)->assertSee($revision);
    $this->get($revision)->assertOk()->assertSee('DEMO31')->assertSee('DEMO33')->assertDontSee('DEMO32')
        ->assertSee('Autorizar correcciones')->assertSee($base.'revisar_datos_generales/33')
        ->assertSee($modificacion)->assertSee($entrega)->assertSee($autorizados)->assertDontSee('bootstrap.min.js', false);
    $this->get($base.'revisar_datos_generales/33')->assertOk()->assertSee('data-panel-contenido', false)
        ->assertSee('Identificación y contacto')->assertSee('Solicitar correcciones')->assertSee('Autorizar datos')
        ->assertSee('v-model="docu.id_tipo_donacion"', false)->assertSee('v-bind:value="donacion.id_tipo_donacion"', false)
        ->assertSee('id="modal_agregar_libro"', false)->assertSee('id="modal_autorizar_datos_personales"', false)
        ->assertSee($base.'estado_reg_personales/33', false)->assertDontSee('bootstrap.min.js', false);
    $this->get($modificacion)->assertOk()->assertSee('DEMO32')->assertDontSee('DEMO31');
    $this->get($entrega)->assertOk()->assertSee('DEMO34')->assertSee($base.'ver_datos_personales_alumno_ti/34/21');
    $this->get($autorizados)->assertOk()->assertSee('DEMO35')->assertDontSee('DEMO36')->assertSee($base.'ver_datos_per_ti_aut/35/21');
    $this->get($base.'carrera_alum_reg_datos/22')->assertOk()->assertSee('Sin datos por autorizar');

    foreach ([
        [$base.'ver_datos_personales_alumno_ti/34/21', $entrega, 34],
        [$base.'ver_datos_per_ti_aut/35/21', $autorizados, 35],
    ] as [$ruta, $regreso, $idAlumno]) {
        $this->get($ruta)->assertOk()->assertSee('data-panel-contenido', false)->assertSee($regreso)
            ->assertSee('Identificación y contacto')->assertSee('Trayectoria escolar')
            ->assertSee('Domicilio')->assertSee('Información complementaria')
            ->assertSee('Donación de libros')->assertSee('Nombre del equipo')->assertSee('Folio fiscal')
            ->assertSee('const idAlumno = '.$idAlumno, false)->assertDontSee('bootstrap.min.js', false);
    }

    $this->get($base.'documento_titulacion_autorizado')->assertOk()->assertSee($proyectos);
    $this->get($proyectos)->assertOk()->assertSee('Proyecto de prueba 35')->assertSee($base.'proyecto-prueba.pdf')
        ->assertSee('Sin documento')->assertDontSee('DEMO34')->assertDontSee('bootstrap.min.js', false);
    $this->get($base.'carrera_informacion/22')->assertOk()->assertSee('Sin proyectos autorizados');

    $registro = fn ($alumno) => DB::table('ti_reg_datos_alum')->where('id_alumno', $alumno)->value('id_reg_dato_alum');

    $this->get($base.'autorizacion_entrega_cd')->assertOk()->assertSee('data-panel-contenido', false)
        ->assertSee('DEMO34')->assertSee('DEMO37')->assertDontSee('DEMO35')
        ->assertSee($base.'autorizar_estudiante', false)->assertSee($base.'modificar_datos_estudiante', false)
        ->assertSee($base.'guardar_enviar_datos_estudiante_informacion', false)
        ->assertSee($base.'mostrar_datos_alumno_informacion/'.$registro(34), false)
        ->assertSee($base.'editar_reporte_titulacion/37', false)->assertSee($base.'enviar_reporte_titulacion/37', false)
        ->assertSee($base.'entrega-prueba.pdf')->assertDontSee('bootstrap.min.js', false);

    $this->get($base.'mostrar_datos_alumno_informacion/'.$registro(34))->assertOk()
        ->assertSee('id="registrar-entrega-asesor"', false)->assertSee('id="registrar-entrega-revisor"', false)
        ->assertSee('name="presidente"', false)->assertSee('name="secretario"', false)
        ->assertSee('id="registrar-entrega-pdf"', false)->assertSee('data-panel-archivo="pdf"', false);
    $this->get($base.'mostrar_datos_alumno_informacion/'.$registro(38))->assertOk()->assertDontSee('type="file"', false);
    $this->get($base.'editar_reporte_titulacion/37')->assertOk()
        ->assertSee('id="editar-entrega-asesor"', false)->assertSee('id="editar-entrega-revisor"', false)
        ->assertSee('value="'.$asesor.'" selected', false)->assertSee('value="'.$revisor.'" selected', false)
        ->assertSee('id="editar-entrega-pdf"', false);
    $this->get($base.'enviar_reporte_titulacion/37')->assertOk()
        ->assertSee('name="id_reg_dato_alum" value="'.$registro(37).'"', false)->assertSee('DEMO37');
});

it('muestra la captura de datos personales del estudiante y sus diálogos en el panel', function () {
    EscenariosPanel::crearEsquema();
    $this->withoutVite();
    $alumno = EscenariosPanel::preparar('alumno', ['reg_alum_ti' => true, 'ti_segunda_etapa' => true]);
    $alumno->tipo_usuario = 1;
    $this->actingAs($alumno);
    $idAlumno = DB::table('gnral_alumnos')->where('id_usuario', $alumno->id)->value('id_alumno');

    $this->get('/titulacion/reg_datos_personales/segunda_etapa')->assertOk()->assertSee('data-panel-contenido', false)
        ->assertSee('Identificación y contacto')->assertSee('Trayectoria escolar')->assertSee('Domicilio')
        ->assertSee('Información complementaria')->assertSee('Guardar datos')->assertSee('Enviar correcciones')
        ->assertSee('v-model="docu.fecha_emision_certificado"', false)->assertSee('v-on:change="municipios_estado($event)"', false)
        ->assertSee('id="modal_enviar_datos_mod"', false)->assertSee('v-bind:disabled="estado_guardar_envio_mod"', false)
        ->assertSee('/titulacion/estado_reg_personales/'.$idAlumno, false)
        ->assertSee('/titulacion/pdf_proyecto_titulacion/'.$idAlumno, false)->assertDontSee('bootstrap.min.js', false);
});
