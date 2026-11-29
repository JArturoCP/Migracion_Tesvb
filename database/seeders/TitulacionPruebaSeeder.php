<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class TitulacionPruebaSeeder extends Seeder
{
    private const CUENTA_CENTRO = 2630;
    private const CORREO_CENTRO = 'centro@titulacion.test';
    private const CARRERA = 1;
    private const SEMESTRE = 9;
    private const TELEFONO = '0000000000';

    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('TitulacionPruebaSeeder solo se puede ejecutar en local o testing.');
        }

        DB::transaction(function () {
            $centro = DB::table('users')->where('id', self::CUENTA_CENTRO)->first(['email']);
            if ($centro && $centro->email !== self::CORREO_CENTRO) {
                throw new RuntimeException('El ID 2630 ya pertenece a otra cuenta. El seeder conserva esa cuenta y cancela la operación.');
            }

            $periodo = DB::table('gnral_periodos')->whereDate('fecha_inicio', '<=', today())
                ->orderByDesc('fecha_inicio')->value('id_periodo');
            $municipio = DB::table('gnral_municipios')->orderBy('id_municipio')->first(['id_municipio', 'id_estado']);
            $jefeDivision = $this->personalDeUnidad(7);
            $abreviacion = DB::table('abreviaciones')->orderBy('id_abreviacion')->value('id_abreviacion');
            if (! $periodo || ! $municipio || ! $jefeDivision || ! $abreviacion) {
                throw new RuntimeException('Carga los catálogos TESVB, un periodo escolar y el responsable de la unidad 7 antes de crear el escenario.');
            }

            $revision = $this->usuario('revision@titulacion.test', 'Revisión Titulación Demo', 2);
            $personalTitulacion = $this->personal('TIT-DEMO-REVISION', 'Revisión Titulación Demo', 9, $revision);
            $coordinacion = $this->usuario('coordinacion@titulacion.test', 'Coordinación Inglés Demo', 2);
            $personalIngles = $this->personal('TIT-DEMO-INGLES', 'Coordinación Inglés Demo', 0, $coordinacion);
            $this->asignarUnidad(19, 'Coordinación de Inglés', $personalIngles);
            $this->completarFirmantes($personalTitulacion, $abreviacion);

            $docentes = $this->docentesDelPeriodo($periodo, $personalTitulacion, $personalIngles);
            // El estado null permite probar la captura inicial con la primera etapa ya autorizada.
            foreach ([
                ['captura', '202699901', null, 3, 8, false],
                ['pendiente', '202699902', 1, 1, 8, false],
                ['correccion', '202699903', 2, 2, 8, false],
                ['entrega', '202699904', 4, 3, 5, false],
                ['jurado', '202699905', 5, 3, 8, true],
                ['reporte', '202699906', 5, 3, 8, false],
            ] as [$caso, $cuenta, $estado, $donacion, $opcion, $entregaAutorizada]) {
                $this->expediente($caso, $cuenta, $estado, $donacion, $opcion, $entregaAutorizada, $jefeDivision, $municipio, $docentes);
            }

            $usuarioCentro = $this->usuario(self::CORREO_CENTRO, 'Centro de Información Demo', 2, self::CUENTA_CENTRO);
            $this->personal('TIT-DEMO-CENTRO', 'Centro de Información Demo', 0, $usuarioCentro);
        });
    }

    private function usuario(string $correo, string $nombre, int $tipo, ?int $id = null): int
    {
        $usuario = DB::table('users')->where('email', $correo)->first();
        if ($usuario) {
            if (($id !== null && (int) $usuario->id !== $id)
                || (int) $usuario->tipo_usuario !== $tipo || $usuario->deleted_at !== null
                || (int) $usuario->activated !== 1 || (int) $usuario->info_ok !== 1
                || ! Hash::check(UsersSeeder::PASSWORD_PRUEBA, $usuario->password)) {
                throw new RuntimeException("La cuenta {$correo} ya existe con datos de acceso distintos. Revísala antes de continuar.");
            }
            return (int) $usuario->id;
        }

        $datos = [
            'email' => $correo, 'name' => $nombre, 'tipo_usuario' => $tipo,
            'activated' => 1, 'info_ok' => 1, 'password' => Hash::make(UsersSeeder::PASSWORD_PRUEBA),
            'created_at' => now(), 'updated_at' => now(),
        ];
        if ($id !== null) {
            $datos['id'] = $id;
        }

        return (int) DB::table('users')->insertGetId($datos);
    }

    private function personal(string $numero, string $nombre, int $departamento, ?int $usuario = null): int
    {
        $identidad = $usuario === null ? ['numero_empleado' => $numero] : ['tipo_usuario' => $usuario];
        $id = DB::table('gnral_personales')->where($identidad)->value('id_personal');
        if ($id !== null) {
            return (int) $id;
        }

        return (int) DB::table('gnral_personales')->insertGetId([
            'numero_empleado' => $numero, 'nombre' => $nombre, 'id_departamento' => $departamento,
            'tipo_usuario' => $usuario, 'esc_procedencia' => 'TESVB Demo', 'horas_maxima' => 40,
            'correo' => strtolower($numero).'@titulacion.test', 'telefono' => self::TELEFONO,
            'celular' => '', 'cedula' => 0, 'sexo' => 'M', 'maximo_horas_ingles' => 0,
        ], 'id_personal');
    }

    private function personalDeUnidad(int $unidad): ?int
    {
        return DB::table('gnral_unidad_personal as unidad')
            ->join('gnral_personales as personal', 'personal.id_personal', '=', 'unidad.id_personal')
            ->where('unidad.id_unidad_admin', $unidad)->value('personal.id_personal');
    }

    private function asignarUnidad(int $unidad, string $nombre, int $personal): void
    {
        $this->insertarSiFalta('gnral_unidad_administrativa', ['id_unidad_admin' => $unidad], [
            'nom_departamento' => $nombre, 'jefe_descripcion' => $nombre, 'created_at' => now(),
        ]);
        $this->insertarSiFalta('gnral_unidad_personal', ['id_personal' => $personal, 'id_unidad_admin' => $unidad], [
            'created_at' => now(),
        ]);
    }

    private function completarFirmantes(int $personalTitulacion, int $abreviacion): void
    {
        foreach ([
            3 => 'Dirección General', 5 => 'Dirección Académica', 7 => 'Jefatura de División',
            16 => 'Subdirección de Servicios', 23 => 'Recursos Humanos', 24 => 'Recursos Materiales',
            28 => 'Departamento de Titulación',
        ] as $unidad => $nombre) {
            $personal = $this->personalDeUnidad($unidad);
            if ($personal === null) {
                $personal = $unidad === 28 ? $personalTitulacion : $this->personal('TIT-DEMO-FIRMA-'.$unidad, $nombre.' Demo', 0);
                $this->asignarUnidad($unidad, $nombre, $personal);
            }

            // El oficio de entrega necesita una abreviación para cada firmante.
            $this->insertarSiFalta('abreviaciones_prof', ['id_personal' => $personal], [
                'id_abreviacion' => $abreviacion, 'created_at' => now(),
            ]);
        }
    }

    private function docentesDelPeriodo(int $periodo, int $personalTitulacion, int $personalIngles): array
    {
        $docentes = DB::table('gnral_horarios as horario')
            ->join('gnral_periodo_carreras as carrera', 'carrera.id_periodo_carrera', '=', 'horario.id_periodo_carrera')
            ->join('gnral_personales as docente', 'docente.id_personal', '=', 'horario.id_personal')
            ->where('carrera.id_periodo', $periodo)->distinct()->orderBy('docente.id_personal')
            ->limit(2)->pluck('docente.id_personal')->all();
        if (count($docentes) === 2) {
            return $docentes;
        }

        $identidad = ['id_periodo' => $periodo, 'id_carrera' => self::CARRERA];
        $id = DB::table('gnral_periodo_carreras')->where($identidad)->value('id_periodo_carrera')
            ?? DB::table('gnral_periodo_carreras')->insertGetId($identidad, 'id_periodo_carrera');
        foreach ([$personalTitulacion, $personalIngles] as $personal) {
            $this->insertarSiFalta('gnral_horarios', ['id_periodo_carrera' => $id, 'id_personal' => $personal], ['aprobado' => '0']);
        }

        return [$personalTitulacion, $personalIngles];
    }

    private function expediente(
        string $caso, string $cuenta, ?int $estado, int $donacion, int $opcion, bool $entregaAutorizada,
        int $jefeDivision, object $municipio, array $docentes,
    ): void
    {
        $correo = $caso.'@titulacion.test';
        $nombre = ucfirst($caso);
        $curp = 'DEPT040105HMCMRN'.substr($cuenta, -2);
        $usuario = $this->usuario($correo, $nombre.' Demo Titulación', 1);
        $ficha = DB::table('gnral_alumnos')->where('id_usuario', $usuario)->first(['cuenta', 'id_alumno', 'id_carrera']);
        if (($ficha && ($ficha->cuenta !== $cuenta || (int) $ficha->id_carrera !== self::CARRERA))
            || DB::table('gnral_alumnos')->where('cuenta', $cuenta)->where('id_usuario', '!=', $usuario)->exists()) {
            throw new RuntimeException("La matrícula de prueba {$cuenta} coincide con un expediente existente.");
        }

        $alumno = $ficha?->id_alumno ?? DB::table('gnral_alumnos')->insertGetId([
            'id_usuario' => $usuario, 'cuenta' => $cuenta, 'nombre' => $nombre, 'apaterno' => 'Demo', 'amaterno' => 'Titulación',
            'id_carrera' => self::CARRERA, 'id_semestre' => self::SEMESTRE, 'grupo' => 1, 'estado' => 1,
            'curp_al' => $curp, 'correo_al' => $correo, 'cel_al' => self::TELEFONO, 'fecha_nac' => '2004-01-05',
            'id_municipio' => $municipio->id_municipio, 'discapacidad' => 0, 'descripcion_discapacidad' => '',
            'lengua' => 0, 'descripcion_lengua' => '', 'id_seguro_social' => 1, 'numero_seguro_social' => '',
            'id_escuela_procedencia' => 1, 'promedio_preparatoria' => 90, 'revalidacion' => 0,
            'id_disponible' => 1, 's_a' => 1, 'id_institucion' => 1, 'folio' => 'TIT-DEMO-'.$cuenta,
        ], 'id_alumno');

        $this->insertarSiFalta('ti_descuentos_alum', ['id_alumno' => $alumno], [
            'id_tipo_desc' => $donacion === 3 ? 3 : 1, 'id_preparatoria' => 1, 'telefono' => self::TELEFONO,
            'fecha_registro' => now(), 'fecha_entrego' => today()->addYear()->toDateString(),
            'id_liberado' => 0, 'fecha_liberacion' => '', 'id_liberado_titulado' => 0,
        ]);
        $this->requisitos($alumno, $correo, $opcion);

        if ($estado === null || DB::table('ti_reg_datos_alum')->where('id_alumno', $alumno)->exists()) {
            return;
        }

        $registro = $this->datosPersonales(
            $alumno, $correo, $nombre, $cuenta, $curp, $estado, $donacion, $opcion, $entregaAutorizada, $jefeDivision, $municipio,
        );
        if ($donacion === 1) {
            DB::table('ti_titulos_libros')->insert([
                'id_reg_dato_alumno' => $registro, 'titulo' => 'Libro de prueba', 'autor' => 'Autor Demo',
                'editorial' => 'Editorial Demo', 'fecha_registro' => now(),
            ]);
        }
        if ($donacion === 2) {
            DB::table('ti_equipos_computo')->insert([
                'id_reg_dato_alum' => $registro, 'nombre_equipo' => 'Teclado de prueba', 'descripcion' => 'Equipo Demo',
                'folio_fiscal' => 'TIT-DEMO-001', 'nombre_tienda' => 'Tienda Demo', 'fecha_registro' => now(),
            ]);
        }
        if ($estado === 5) {
            $this->registrarFechaJurado($alumno, $docentes, $entregaAutorizada);
        }
    }

    private function requisitos(int $alumno, string $correo, int $opcion): void
    {
        $campos = [
            'correo_electronico' => $correo, 'id_opcion_titulacion' => $opcion, 'id_estado_enviado' => 4,
            'fecha_registro' => now(), 'id_liberado_titulado' => 0,
            'evi_constancia_adeudo' => 1, 'estado_constancia_adeudo' => 1,
            'comentario_constancia_adeudo' => '', 'pdf_constancia_adeudo' => '',
        ];
        foreach ([
            'acta_nac', 'curp', 'certificado_prep', 'certificado_tesvb', 'constancia_ss', 'certificado_acred_ingles',
            'opcion_titulacion', 'reporte_result_egel', 'pago_titulo', 'pago_contancia', 'pago_derecho_ti',
            'pago_integrante_jurado', 'acta_residencia', 'pago_concepto_autenticacion',
        ] as $documento) {
            $campos['evi_'.$documento] = 1;
            $campos['estado_'.$documento] = 1;
            $campos['cal_'.$documento] = 1;
            $campos['comentario_'.$documento] = '';
            $campos['pdf_'.$documento] = '';
        }
        $this->insertarSiFalta('ti_requisitos_titulacion', ['id_alumno' => $alumno], $campos);
    }

    private function datosPersonales(
        int $alumno, string $correo, string $nombre, string $cuenta, string $curp, int $estado,
        int $donacion, int $opcion, bool $entregaAutorizada, int $jefeDivision, object $municipio,
    ): int
    {
        $datos = [
            'id_alumno' => $alumno, 'correo_electronico' => $correo, 'no_cuenta' => $cuenta,
            'nombre_al' => $nombre, 'apaterno' => 'Demo', 'amaterno' => 'Titulación', 'curp_al' => $curp,
            'id_carrera' => self::CARRERA, 'id_semestre' => self::SEMESTRE, 'id_tipo_estudiante' => 1,
            'id_plan_estudio' => 1, 'promedio_general_tesvb' => 90, 'reprobacion_mat' => 2,
            'num_sem_cursados' => self::SEMESTRE, 'id_opcion_titulacion' => $opcion, 'nom_proyecto' => 'Proyecto de Titulación Demo',
            'fecha_emision_certificado' => today()->subMonth()->toDateString(), 'fecha_reg_tramite_titulacion' => today()->toDateString(),
            'fecha_pag_derechos_titulacion' => today()->toDateString(), 'fecha_ingreso_tesvb' => '2022-08-01', 'fecha_egreso_tesvb' => '2026-07-01',
            'calle_domicilio' => 'Calle Demo', 'numero_domicilio' => '1', 'colonia_domicilio' => 'Colonia Demo',
            'municipio_domicilio' => $municipio->id_municipio, 'entidad_federativa' => $municipio->id_estado,
            'telefono' => self::TELEFONO, 'id_jefe_division' => $jefeDivision, 'nom_empresa' => 'Empresa Demo',
            'id_red_social' => 1, 'nombre_usuario_red' => 'demo.titulacion', 'id_tipo_donacion' => $donacion,
            'presenta_discapacidad' => 2, 'discapacidad_que_presenta' => '', 'lengua_indigena' => 2, 'habla_lengua_indigena' => '',
            'mencion_honorifica' => 2, 'id_nacionalidad' => 1,
            'fecha_ingreso_preparatoria' => '2019-08-01', 'fecha_egreso_preparatoria' => '2022-07-01',
            'id_estado_enviado' => $estado, 'fecha_registro' => now(), 'fecha_envio' => now(),
            'comentario' => $estado === 2 ? 'Revisa el nombre del proyecto antes de reenviar.' : '',
            'id_enviado_biblioteca' => (int) $entregaAutorizada, 'id_liberado_titulado' => 0,
        ];
        foreach (['jefe_division', 'director_general', 'director_academico', 'subdirector_servicios', 'jefe_titulacion', 'jefe_personal', 'jefe_recursos'] as $cargo) {
            $datos['nombre_'.$cargo] = '';
            $datos['sexo_'.$cargo] = '';
        }

        return (int) DB::table('ti_reg_datos_alum')->insertGetId($datos, 'id_reg_dato_alum');
    }

    private function registrarFechaJurado(int $alumno, array $docentes, bool $entregaAutorizada): void
    {
        $sala = DB::table('ti_sala')->where('id_estado', 1)->orderBy('id_sala')->value('id_sala');
        $horario = DB::table('ti_horarios_dias')->orderBy('id_horarios_dias')->value('id_horarios_dias');
        if (! $sala || ! $horario) {
            throw new RuntimeException('Registra una sala activa y un horario de Titulación para preparar la prueba de jurado.');
        }

        $mencion = DB::table('ti_mencion_honorifica')->insertGetId([
            'id_alumno' => $alumno, 'no_registro' => 0, 'libro_registro' => 0, 'fecha_registro_dato' => '',
        ], 'id_mencion_honorifica');
        $this->insertarSiFalta('ti_fecha_jurado_alumn', ['id_alumno' => $alumno], [
            'fecha_titulacion' => $entregaAutorizada ? today()->addWeek()->format('d-m-Y') : '', 'id_horarios_dias' => $horario,
            'id_sala' => $sala, 'fecha_registro' => now(), 'id_estado_enviado' => 0, 'comentario' => '',
            'oficio_noti_jurado_jefe' => '', 'fecha_oficio_noti_jurado_jefe' => '', 'id_oficio_noti_jurado_jefe' => 0,
            'oficio_noti_jurado_estudiante' => '', 'fecha_oficio_noti_jurado_estudiante' => '', 'id_oficio_noti_jurado_estudiante' => 0,
            'carta_compromiso' => '', 'mencion_honorifica' => '', 'fecha_mencion_honorifica' => '', 'id_mencion_honorifica' => $mencion,
            'revisor' => $docentes[1], 'asesor' => $docentes[0], 'pdf_reporte_titulacion' => '',
            'id_autorizar_agendar_jurado' => (int) $entregaAutorizada, 'id_liberado_titulado' => 0,
        ]);
    }

    private function insertarSiFalta(string $tabla, array $identidad, array $datos): void
    {
        $consulta = DB::table($tabla);
        if (! $consulta->where($identidad)->exists()) {
            $consulta->insert($identidad + $datos);
        }
    }
}
