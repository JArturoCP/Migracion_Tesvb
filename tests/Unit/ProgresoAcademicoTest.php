<?php

namespace Tests\Unit;

use App\Exports\Historial_academicoExport;
use App\Http\Controllers\Cal_historial_academicoController;
use App\Services\Panel\ProgresoAcademico;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProgresoAcademicoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        self::assertSame('sqlite', config('database.default'));
        self::assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->travelTo(\Carbon\Carbon::parse('2026-12-02 09:00', 'America/Mexico_City'));
        DB::unprepared(<<<'SQL'
            CREATE TABLE gnral_periodos (id_periodo INTEGER PRIMARY KEY, fecha_inicio TEXT, siglas TEXT, year INTEGER);
            CREATE TABLE gnral_alumnos (id_alumno INTEGER PRIMARY KEY, id_usuario INTEGER, id_carrera INTEGER, cuenta TEXT, nombre TEXT, apaterno TEXT, amaterno TEXT, folio TEXT);
            CREATE TABLE gnral_carreras (id_carrera INTEGER PRIMARY KEY, nombre TEXT);
            CREATE TABLE gnral_reticulas (id_reticula INTEGER PRIMARY KEY, id_carrera INTEGER, clave TEXT);
            CREATE TABLE gnral_materias (id_materia INTEGER PRIMARY KEY, id_reticula INTEGER, clave TEXT, nombre TEXT, unidades INTEGER, creditos INTEGER, id_semestre INTEGER);
            CREATE TABLE eva_carga_academica (id_carga_academica INTEGER PRIMARY KEY, id_alumno INTEGER, id_materia INTEGER, id_periodo INTEGER, id_status_materia INTEGER, id_tipo_curso INTEGER, tipo_alumno TEXT);
            CREATE TABLE eva_validacion_de_cargas (id_alumno INTEGER, id_periodo INTEGER, estado_validacion INTEGER);
            CREATE TABLE cal_unidades (id_unidad INTEGER PRIMARY KEY, abreviacion TEXT);
            CREATE TABLE cal_evaluaciones (id_evaluacion INTEGER PRIMARY KEY, id_carga_academica INTEGER, id_unidad INTEGER, calificacion INTEGER, esc INTEGER);
            CREATE TABLE cal_eliminacion_materia (id_eliminacion_materia INTEGER, id_carga_academica INTEGER, fecha TEXT);
            CREATE TABLE cal_residencia (id_cal_residencia INTEGER PRIMARY KEY, id_alumno INTEGER, calificacion INTEGER, clave TEXT, fecha_termino TEXT);
            CREATE TABLE cal_servicio_social (id_servicio_social INTEGER PRIMARY KEY, id_alumno INTEGER, calificacion INTEGER, clave TEXT, fecha_termino TEXT);
            CREATE TABLE cal_actividades_complementarias (id_actividades_comple INTEGER PRIMARY KEY, id_alumno INTEGER, cal TEXT, clave TEXT);
            CREATE TABLE cal_plan (id_plan INTEGER PRIMARY KEY, id_carrera INTEGER, plan TEXT);
            CREATE TABLE cal_especialidad (id_especialidad INTEGER PRIMARY KEY, id_carrera INTEGER, especialidad TEXT);
            CREATE TABLE resi_anteproyecto (id_anteproyecto INTEGER, id_alumno INTEGER, id_periodo INTEGER, estado_enviado INTEGER);
            INSERT INTO gnral_periodos VALUES (19,'2024-01-01','A',2024),(20,'2025-01-01','B',2025),(21,'2025-08-01','C',2025),(22,'2026-08-01','D',2026),(23,'2027-01-01','E',2027);
            INSERT INTO gnral_alumnos VALUES (7,70,1,'FICTICIO','Prueba','Estudiante','Demo',NULL);
            INSERT INTO gnral_carreras VALUES (1,'Ingeniería en Sistemas Computacionales');
            INSERT INTO gnral_reticulas VALUES (11,1,'PLAN-A'),(12,1,'PLAN-B');
            INSERT INTO cal_plan VALUES (1,1,'Plan de prueba');
            INSERT INTO cal_especialidad VALUES (1,1,'Especialidad de prueba');
            INSERT INTO cal_unidades VALUES (10,'U1'),(20,'U2'),(30,'U1');
            INSERT INTO eva_validacion_de_cargas VALUES (7,19,2),(7,20,2),(7,21,10),(7,22,8),(7,23,9),(8,21,2);
            SQL);
        config([
            'tesvb_creditos.programas.ingenieria-sistemas' => ['ISIE-IAD-2026-01', 'PLAN-A', 'PLAN-B'],
        ]);
    }

    private function indicador(): array
    {
        return app(ProgresoAcademico::class)->paraFichaVerificada((object) [
            'id_alumno' => 7,
            'id_carrera' => 1,
            'carrera' => DB::table('gnral_carreras')->where('id_carrera', 1)->value('nombre'),
        ]);
    }

    private function materia(int $id, int $reticula = 11, ?string $clave = null): void
    {
        DB::table('gnral_materias')->insert([
            'id_materia' => $id, 'id_reticula' => $reticula, 'clave' => $clave ?? ('F-'.$id),
            'nombre' => 'Detalle histórico ficticio', 'unidades' => 2, 'creditos' => 5, 'id_semestre' => 1,
        ]);
    }

    private function intento(int $id, int $materia, int $periodo, array $notas, ?string $tipo = null, int $alumno = 7): void
    {
        DB::table('eva_carga_academica')->insert([
            'id_carga_academica' => $id, 'id_alumno' => $alumno, 'id_materia' => $materia, 'id_periodo' => $periodo,
            'id_status_materia' => 1, 'id_tipo_curso' => $periodo === 20 ? 1 : 2, 'tipo_alumno' => $tipo,
        ]);
        foreach ($notas as $unidad => $nota) {
            DB::table('cal_evaluaciones')->insert([
                'id_carga_academica' => $id, 'id_unidad' => $unidad, 'calificacion' => $nota, 'esc' => 0,
            ]);
        }
    }

    public function test_concilia_pantalla_y_excel_con_el_mismo_corte_y_distingue_promedio_anterior(): void
    {
        foreach ([1, 2, 3, 4] as $id) {
            $this->materia($id);
        }
        $this->intento(1, 1, 20, [10 => 59, 20 => 88]);
        $this->intento(2, 1, 21, [10 => 86, 20 => 87], 'C');
        $this->intento(3, 2, 20, [10 => 66, 20 => 90]);
        $this->intento(4, 3, 20, [10 => 92, 20 => 94], 'R');
        $this->intento(5, 4, 21, [10 => 100, 20 => 100]);
        DB::table('cal_eliminacion_materia')->insert(['id_carga_academica' => 5]);
        DB::table('cal_residencia')->insert(['id_alumno' => 7, 'calificacion' => 90, 'clave' => 'RES-0001', 'fecha_termino' => '2026-07-01']);
        DB::table('cal_servicio_social')->insert(['id_alumno' => 7, 'calificacion' => 80, 'clave' => 'SSC-0001', 'fecha_termino' => '2026-06-01']);
        DB::table('cal_actividades_complementarias')->insert(['id_alumno' => 7, 'cal' => 'ACA', 'clave' => 'ACC-0001']);
        session(['periodotrabaja' => 22, 'periodo_actual' => 22, 'usuario_alumno' => 70]);

        $resultado = $this->indicador();
        self::assertSame('70.00', $resultado['promedio']); // (87 + 0 + 93 + 90 + 80) / 5.
        self::assertSame(30, $resultado['academicos']);
        self::assertSame(35, $resultado['total']);
        self::assertSame(13.46, $resultado['porcentaje']);
        self::assertSame(225, $resultado['restantes']);

        $controlador = new Cal_historial_academicoController;
        $pantalla = $controlador->historial_alumno(7, 1)->getData();
        $excel = (new Historial_academicoExport(7, 1, 1, 2))->view()->getData();
        foreach ([$pantalla, $excel] as $fuente) {
            self::assertSame($resultado['promedio'], $fuente['promedio_f']);
            self::assertSame($resultado['total'], (int) $fuente['contar_creditos']);
        }
        self::assertSame(88.0, $controlador->al_cal_academico()->getData()['promedio_alumno']);
        self::assertStringNotContainsString('Detalle histórico ficticio', json_encode($resultado));
    }

    public function test_periodo_en_curso_y_otro_estudiante_no_alteran_el_acumulado(): void
    {
        $this->materia(1, 12);
        $this->materia(2, 12);
        $this->intento(1, 1, 20, [10 => 81, 20 => 82]);
        $this->intento(2, 1, 22, [10 => null]);
        $this->intento(3, 2, 21, [10 => 100, 20 => 100], null, 8);
        $antes = $this->indicador();
        session(['periodo_actual' => 20, 'periodotrabaja' => 19, 'usuario_alumno' => 999]);
        $despues = $this->indicador();
        self::assertSame($antes, $despues);
        self::assertSame('82.00', $despues['promedio']);
        self::assertSame(5, $despues['academicos']);
        self::assertSame(260, $despues['requisito_total']);
        self::assertSame(255, $despues['restantes']);
    }

    #[DataProvider('incidencias')]
    public function test_incidentes_no_se_convierten_en_cero_o_creditos(string $tipo): void
    {
        $this->materia(1, clave: $tipo === 'residencia sin acta' ? 'RES-001' : null);
        $this->intento(1, 1, $tipo === 'histórico sin fuente' ? 19 : 20, match ($tipo) {
            'nula' => [10 => null, 20 => 90],
            'ordinal duplicado' => [10 => 90, 30 => 91],
            'parcial' => [10 => 91],
            default => [10 => 90, 20 => 90],
        });
        if ($tipo === 'intento duplicado') {
            $this->intento(2, 1, 20, [10 => 95, 20 => 88]);
        }
        $resultado = $this->indicador();
        self::assertSame('Por verificar', $resultado['estado']);
        self::assertNull($resultado['promedio']);
        self::assertNull($resultado['academicos']);
        self::assertNull($resultado['porcentaje']);
    }

    public static function incidencias(): array
    {
        return [['nula'], ['ordinal duplicado'], ['parcial'], ['intento duplicado'], ['histórico sin fuente'], ['residencia sin acta']];
    }

    public function test_registros_pendientes_y_residencia_en_dos_fuentes(): void
    {
        $this->materia(1);
        $this->materia(1265, clave: 'RES-001');
        $this->materia(21, clave: 'ACC-0001');
        $this->intento(1, 1, 21, [10 => 77, 20 => 78]);
        $this->intento(2, 1265, 21, [10 => 99]);
        $this->intento(3, 21, 21, [10 => 100, 20 => 100]);
        DB::table('cal_residencia')->insert(['id_alumno' => 7, 'calificacion' => 90, 'clave' => 'RES-0001', 'fecha_termino' => '2026-06-01']);
        DB::table('cal_servicio_social')->insert(['id_alumno' => 7, 'calificacion' => null, 'clave' => 'SSC-0001', 'fecha_termino' => '']);
        $resumen = $this->indicador();
        self::assertSame('84.00', $resumen['promedio']);
        self::assertSame(15, $resumen['academicos']);
        DB::table('cal_actividades_complementarias')->insert(['id_alumno' => 7, 'cal' => 'PEND', 'clave' => 'ACC-0001']);
        $resumen = $this->indicador();
        self::assertNull($resumen['total']);
        self::assertNull($resumen['porcentaje']);
        self::assertSame('Acreditación por verificar', $resumen['complementarios']['estado']);
    }

    public function test_inicio_sin_notas_y_requisito_sin_evidencia(): void
    {
        self::assertSame('Sin información disponible', $this->indicador()['estado']);
        self::assertNull($this->indicador()['promedio']);
        self::assertSame(0, $this->indicador()['academicos']);
        self::assertNull($this->indicador()['requisito_total']);
        $this->materia(1);
        $this->materia(2, 12);
        $this->intento(1, 1, 20, [10 => 74, 20 => 76]);
        $this->intento(2, 2, 21, [10 => 84, 20 => 86]);
        $indicador = $this->indicador();
        self::assertSame('80.00', $indicador['promedio']);
        self::assertNull($indicador['requisito_total']);
        self::assertNull($indicador['restantes']);
    }

    public function test_primer_periodo_antes_de_20_sin_antecedentes_y_requisito_desconocido(): void
    {
        DB::table('gnral_periodos')->where('id_periodo', '>', 19)->delete();
        $this->materia(1);
        DB::table('gnral_reticulas')->where('id_reticula', 11)->update(['clave' => 'CLV-001']);
        $this->intento(1, 1, 19, []);
        $datos = $this->indicador();

        self::assertTrue($datos['sin_periodos_previos']);
        self::assertSame('sin_historial_previo', $datos['motivo_historial']);
        self::assertSame('requisito_sin_confirmar', $datos['motivo_plan']);
        self::assertNull($datos['promedio']);
        self::assertSame(0, $datos['academicos']);
        self::assertSame(0, $datos['total']);
        self::assertSame('sin_registro', $datos['complementarios']['motivo']);
        self::assertNull($datos['porcentaje']);
    }

    public function test_distingue_una_reprobacion_cerrada_de_un_historial_ausente(): void
    {
        $this->materia(1);
        $this->intento(1, 1, 20, [10 => 51, 20 => 89]);
        $datos = $this->indicador();

        self::assertSame('0.00', $datos['promedio']);
        self::assertSame(0, $datos['academicos']);
        self::assertNull($datos['motivo_historial']);
    }

    public function test_un_fallo_al_consultar_la_reticula_conserva_creditos_y_promedio(): void
    {
        $this->materia(1);
        $this->intento(1, 1, 20, [10 => 80, 20 => 84]);
        DB::statement('DROP TABLE gnral_reticulas');
        $datos = $this->indicador();

        self::assertSame('82.00', $datos['promedio']);
        self::assertSame(5, $datos['total']);
        self::assertSame('consulta', $datos['motivo_plan']);
        self::assertNull($datos['porcentaje']);
    }

    public function test_un_registro_especial_inconsistente_no_oculta_la_ausencia_de_periodos_previos(): void
    {
        DB::table('gnral_periodos')->where('id_periodo', '>', 19)->delete();
        DB::table('cal_residencia')->insert([
            'id_alumno' => 7, 'calificacion' => 85, 'clave' => 'SIN-VALIDAR', 'fecha_termino' => '',
        ]);
        DB::table('cal_actividades_complementarias')->insert(['id_alumno' => 7, 'cal' => 'PEND', 'clave' => 'ACC-0001']);
        $datos = $this->indicador();

        self::assertTrue($datos['sin_periodos_previos']);
        self::assertSame('requisito_inconsistente', $datos['motivo_historial']);
        self::assertSame('registro_inconsistente', $datos['complementarios']['motivo']);
        self::assertNull($datos['total']);
    }

    #[DataProvider('programasOficiales')]
    public function test_cada_programa_aplica_su_requisito_aunque_el_catalogo_sea_parcial(string $carrera, string $clave): void
    {
        DB::table('gnral_carreras')->where('id_carrera', 1)->update(['nombre' => $carrera]);
        DB::table('gnral_reticulas')->insert(['id_reticula' => 37, 'id_carrera' => 1, 'clave' => $clave]);
        $this->materia(1, 37);
        $this->intento(1, 1, 22, [10 => 100, 20 => 100]);
        DB::table('eva_validacion_de_cargas')->where('id_alumno', 7)->where('id_periodo', '<', 22)->delete();

        $datos = $this->indicador();
        self::assertTrue($datos['sin_periodos_previos']);
        self::assertNull($datos['promedio']);
        self::assertSame(0, $datos['total']);
        self::assertSame(255, $datos['requisito_academico']);
        self::assertSame(5, $datos['requisito_complementario']);
        self::assertSame(260, $datos['requisito_total']);
        self::assertSame(260, $datos['restantes']);
        self::assertSame(0.0, $datos['porcentaje']);
    }

    public static function programasOficiales(): array
    {
        return [
            'Administración, 25' => ['Licenciatura en Administración', 'LADE-GCO-2023-01'],
            'Arquitectura, 25' => ['Arquitectura', 'ARQE-ADC-2025-01'],
            'Gastronomía, 25' => ['Licenciatura en Gastronomía', 'GASE-SOB-2025-01'],
            'Civil, 25' => ['Ingeniería Civil', 'ICIE-CNS-2023-01'],
            'Eléctrica, 26' => ['Ingeniería Eléctrica', 'IELE-DSE-2023-01'],
            'Forestal, 25' => ['Ingeniería Forestal', 'IFOR-2010-226'],
            'Industrial, 35' => ['Ingeniería Industrial', 'IINE-CMA-2023-01'],
            'Mecatrónica, 35' => ['Ingeniería Mecatrónica', 'IMCE-STA-2025-01'],
            'Sistemas, 25' => ['Ingeniería en Sistemas Computacionales', ' isie-iad-2026-01 '],
            'Turismo, 35' => ['Licenciatura en Turismo', 'LTUE-LNT-2025-01'],
        ];
    }

    public function test_la_clave_generica_o_de_otra_carrera_no_confirma_equivalencia(): void
    {
        $this->materia(1);
        $this->intento(1, 1, 21, [10 => 90, 20 => 90]);
        foreach (['ISIC-2010-224', 'ARQE-ADC-2025-01'] as $clave) {
            DB::table('gnral_reticulas')->where('id_reticula', 11)->update(['clave' => $clave]);
            $datos = $this->indicador();
            self::assertSame('requisito_sin_confirmar', $datos['motivo_plan']);
            self::assertSame(5, $datos['total']);
            self::assertNull($datos['porcentaje']);
        }
        DB::table('gnral_reticulas')->where('id_reticula', 11)->update(['clave' => 'ISIE-IAD-2026-01', 'id_carrera' => 2]);
        self::assertSame('reticula_no_conciliada', $this->indicador()['motivo_plan']);
    }

    public function test_requisito_confirmado_con_creditos_acreditados_no_determinados(): void
    {
        $this->materia(1);
        $this->intento(1, 1, 21, [10 => 90]);
        $datos = $this->indicador();

        self::assertSame(260, $datos['requisito_total']);
        self::assertNull($datos['total']);
        self::assertNull($datos['restantes']);
        self::assertNull($datos['porcentaje']);
    }

    #[DataProvider('creditosAlCierre')]
    public function test_catalogo_con_optativas_y_requisitos_cargados_sin_duplicar_creditos(
        bool $exceso, int $total, ?float $porcentaje, ?int $restantes,
    ): void {
        DB::table('gnral_reticulas')->where('id_reticula', 11)->update(['clave' => 'ISIE-IAD-2026-01']);
        foreach (range(1, 48) as $id) {
            $this->materia($id);
            if ($id < 48 || $exceso) {
                $this->intento($id, $id, 21, [10 => 90, 20 => 90]);
            }
        }
        foreach (['ISC-RES', 'ISC-SSC', 'ISC-ACC'] as $i => $clave) {
            $id = 50 + $i;
            $this->materia($id, clave: $clave);
            $this->intento($id, $id, 21, [10 => 100, 20 => 100]);
        }
        DB::table('cal_residencia')->insert(['id_alumno' => 7, 'calificacion' => 90, 'clave' => 'RES-0001', 'fecha_termino' => '2026-06-01']);
        DB::table('cal_servicio_social')->insert(['id_alumno' => 7, 'calificacion' => 90, 'clave' => 'SSC-0001', 'fecha_termino' => '2026-06-01']);
        DB::table('cal_actividades_complementarias')->insert(['id_alumno' => 7, 'cal' => 'ACA', 'clave' => 'ACC-0001']);

        $datos = $this->indicador();
        self::assertSame($total - 5, $datos['academicos']);
        self::assertSame(5, $datos['complementarios']['acreditados']);
        self::assertSame($total, $datos['total']);
        self::assertSame(260, $datos['requisito_total']);
        self::assertSame('90.00', $datos['promedio']);
        self::assertSame($porcentaje, $datos['porcentaje']);
        self::assertSame($restantes, $datos['restantes']);
    }

    public static function creditosAlCierre(): array
    {
        return ['completo' => [false, 260, 100.0, 0], 'exceso' => [true, 265, null, null]];
    }

    public function test_claves_del_catalogo_no_validan_el_registro_individual(): void
    {
        DB::table('gnral_reticulas')->where('id_reticula', 11)->update(['clave' => 'ISIE-IAD-2026-01']);
        $this->materia(1);
        $this->materia(2, clave: 'ISC-RES');
        $this->intento(1, 1, 21, [10 => 90, 20 => 90]);
        $this->intento(2, 2, 21, [10 => 100, 20 => 100]);
        self::assertSame('requisito_sin_acta', $this->indicador()['motivo_historial']);

        DB::table('cal_residencia')->insert(['id_alumno' => 7, 'calificacion' => 90, 'clave' => 'ISC-RES', 'fecha_termino' => '2026-06-01']);
        DB::table('cal_actividades_complementarias')->insert(['id_alumno' => 7, 'cal' => 'ACA', 'clave' => 'ISC-ACC']);
        $datos = $this->indicador();
        self::assertSame('requisito_inconsistente', $datos['motivo_historial']);
        self::assertSame('registro_inconsistente', $datos['complementarios']['motivo']);
        self::assertSame(260, $datos['requisito_total']);
        self::assertNull($datos['total']);
    }
}
