<?php

namespace Tests\Unit;

use App\Services\Panel\AgendaAcademica;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AgendaAcademicaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        self::assertSame('sqlite', config('database.default'));
        self::assertSame(':memory:', config('database.connections.sqlite.database'));
        DB::statement('CREATE TABLE plan_dias_no_laborales (id_periodo INTEGER, fecha TEXT)');
        DB::statement('CREATE TABLE plan_dias_vacaciones (id_periodo INTEGER, f_inicio TEXT, f_final TEXT)');
    }

    private function agenda(array $clases, string $ahora, array $periodo = []): array
    {
        return (new AgendaAcademica)->paraHorario($periodo + [
            'estado' => 'disponible',
            'id_periodo' => 10,
            'periodo' => 'AGO-DIC 2026',
            'inicio' => '2026-08-01',
            'termino' => '2026-12-31',
            'clases' => $clases,
        ], CarbonImmutable::parse($ahora, 'America/Mexico_City'));
    }

    private static function clase(string $hora, array $datos = []): array
    {
        return $datos + [
            'dia' => 'VIERNES', 'hora' => $hora, 'materia' => 'Bases de datos', 'aula' => 'A-01',
            'id_materia' => 20, 'id_grupo' => 30, 'id_docente' => 40, 'id_asignacion' => 50, 'id_aula' => 60,
            'aprobado' => true,
        ];
    }

    #[DataProvider('cantidades')]
    public function test_conserva_cualquier_cantidad_de_bloques(int $cantidad): void
    {
        $clases = [];
        for ($i = 0; $i < $cantidad; $i++) {
            $clases[] = self::clase(sprintf('%02d:00-%02d:00', $i + 7, $i + 8), ['id_asignacion' => $i + 1]);
        }

        $agenda = $this->agenda(array_reverse($clases), '2026-12-04 06:30');
        self::assertCount($cantidad, $agenda['bloques']);
        self::assertSame($cantidad === 0 ? 'sin_clases' : 'hoy', $agenda['estado']);
    }

    public static function cantidades(): array
    {
        return [[0], [1], [3], [6], [8], [10]];
    }

    public function test_agrupa_solo_la_misma_asignacion_y_aula_sin_saltar_descansos(): void
    {
        $agenda = $this->agenda([
            self::clase('08:00-09:00'),
            self::clase('09:00-10:00'),
            self::clase(' 09:00 - 10:00 '),
            self::clase('10:00-11:00'),
            self::clase('11:00-12:00', ['id_aula' => 61, 'aula' => 'A-02']),
            self::clase('12:00-13:00', ['id_materia' => 21]),
            self::clase('14:00-15:00'),
            self::clase('15:00-16:00', ['id_docente' => 41]),
            self::clase('16:00-18:00'),
            self::clase('18:00-19:00', ['id_grupo' => 31]),
            self::clase('19:00-20:00', ['id_asignacion' => 51]),
        ], '2026-12-04 07:00');
        self::assertSame([180, 60, 60, 60, 60, 120, 60, 60], array_map(
            fn ($bloque) => $bloque['fin'] - $bloque['inicio'], $agenda['bloques']
        ));
    }

    public function test_distingue_datos_incompletos_y_nunca_inventa_horas(): void
    {
        $agenda = $this->agenda([
            self::clase('06:00'),
            self::clase('09:00-08:00'),
            self::clase('24:01-25:00'),
            self::clase('hora pendiente'),
            self::clase('11:00-12:00', ['dia' => 'DESCONOCIDO']),
            self::clase('09:00-10:00'),
        ], '2026-12-04 08:00');

        self::assertTrue($agenda['incompleto']);
        self::assertSame([540, 360, 540, null, null], array_column($agenda['bloques'], 'inicio'));
        self::assertSame([600, null, null, null, null], array_column($agenda['bloques'], 'fin'));
        self::assertSame('Próxima clase', $agenda['bloques'][0]['estado']);
        self::assertSame('Hora de término sin confirmar', $agenda['bloques'][1]['estado']);
    }

    #[DataProvider('horas')]
    public function test_distingue_limites_y_jornadas(string $ahora, string $estado, string $primera, int $finalizadas): void
    {
        $agenda = $this->agenda([
            self::clase('08:00-09:00'),
            self::clase('10:00-11:00'),
            self::clase('08:00-09:00', ['dia' => 'DOMINGO']),
        ], $ahora);

        self::assertSame($estado, $agenda['estado']);
        self::assertSame($primera, $agenda['bloques'][0]['estado'] ?? 'Programada');
        self::assertCount($finalizadas, $agenda['finalizadas']);
    }

    public static function horas(): array
    {
        return [
            'antes' => ['2026-12-04 07:59:59', 'hoy', 'Próxima clase', 0],
            'inicio exacto' => ['2026-12-04 08:00:00', 'hoy', 'En curso según horario', 0],
            'término exacto' => ['2026-12-04 09:00:00', 'hoy', 'Próxima clase', 1],
            'segunda clase' => ['2026-12-04 10:00:00', 'hoy', 'En curso según horario', 1],
            'viernes acabado' => ['2026-12-04 11:00:00', 'siguiente', 'Programada', 2],
            'sábado sin horario' => ['2026-12-05 10:00:00', 'siguiente', 'Programada', 0],
            'domingo programado' => ['2026-12-06 08:01:00', 'hoy', 'En curso según horario', 0],
            'conversión institucional' => ['2026-12-04T14:00:00Z', 'hoy', 'En curso según horario', 0],
        ];
    }

    public function test_excepciones_del_periodo_son_acotadas_y_conservan_el_horario_semanal(): void
    {
        foreach ([[10, '2026-12-04'], [10, '2026-12-04'], [11, '2026-12-08'], [null, '2026-12-08'],
            [10, '2026-12-06'], [10, '2026-12-35'], [10, '0000-00-00'], [10, ''], [10, null]] as [$periodo, $fecha]) {
            DB::table('plan_dias_no_laborales')->insert(['id_periodo' => $periodo, 'fecha' => $fecha]);
        }
        foreach ([[10, '2026-12-07', '2026-12-07'], [10, '2026-12-07', '2026-12-07'],
            [10, '2026-12-08', '2026-12-07'], [10, '2026-12-08', '2027-01-01'], [10, null, '2026-12-08']] as [$periodo, $desde, $hasta]) {
            DB::table('plan_dias_vacaciones')->insert(['id_periodo' => $periodo, 'f_inicio' => $desde, 'f_final' => $hasta]);
        }
        $clases = array_map(fn ($dia) => self::clase('08:00-09:00', ['dia' => $dia]), ['VIERNES', 'DOMINGO', 'LUNES', 'MARTES']);
        $agenda = $this->agenda($clases, '2026-12-04 07:00');
        self::assertStringContainsString('Día no laboral', $agenda['excepcion']);
        self::assertSame('2026-12-08', $agenda['fecha']);
        self::assertCount(1, $agenda['horario_en_excepcion']);

        $vacaciones = $this->agenda($clases, '2026-12-07 07:00');
        self::assertStringContainsString('Vacaciones', $vacaciones['excepcion']);
        self::assertSame('2026-12-08', $vacaciones['fecha']);
    }

    public function test_ausencia_de_calendario_cambio_de_dia_y_fin_de_periodo(): void
    {
        Schema::drop('plan_dias_no_laborales');
        Schema::drop('plan_dias_vacaciones');
        $bloques = [self::clase('08:00-09:00')];
        self::assertSame('2026-12-11', $this->agenda($bloques, '2026-12-05 00:00')['fecha']);
        self::assertSame('sin_siguiente', $this->agenda($bloques, '2026-12-04 09:00', ['termino' => '2026-12-04'])['estado']);
        self::assertSame('periodo', $this->agenda($bloques, '2026-12-05', ['termino' => '2026-12-04'])['estado']);
        self::assertSame('periodo', $this->agenda($bloques, '2026-12-04', ['inicio' => ''])['estado']);
        self::assertSame(1, $this->agenda($bloques, '2026-12-04 07:59:59')['actualizar_en']);
    }

    public function test_no_publica_eventos_de_planeaciones_sin_regla_de_publicacion(): void
    {
        DB::statement('CREATE TABLE plan_encabezado (id_encabezado INTEGER, id_periodo INTEGER, id_carrera INTEGER, id_temario INTEGER, grupo INTEGER, id_personal INTEGER)');
        DB::statement('CREATE TABLE plan_temarios (id_temario INTEGER, id_materia INTEGER)');
        DB::statement('CREATE TABLE plan_secuencia_didacticas (id_secuencia INTEGER, id_encabezado INTEGER, fecha_sesion TEXT, numero_sesion INTEGER, horas_teoria INTEGER)');
        DB::statement('CREATE TABLE plan_eventos (id_evento INTEGER, descripcion TEXT, deleted_at TEXT)');
        DB::statement('CREATE TABLE plan_eventos_sesion (id_evento INTEGER, id_secuencia INTEGER)');
        DB::statement('INSERT INTO plan_encabezado VALUES (1, 10, 2, 20, 30, 40), (2, 10, 3, 21, 30, 41), (3, NULL, 2, 20, 30, 40)');
        DB::statement('INSERT INTO plan_temarios VALUES (20, 20), (21, 21)');
        DB::statement("INSERT INTO plan_secuencia_didacticas VALUES (1, 1, '2026-12-04', 1, 1), (2, 1, '2026-12-04', 1, 2), (3, 2, '2026-12-04', 1, 2)");
        DB::statement("INSERT INTO plan_eventos VALUES (1, 'Actividad interna', NULL), (2, 'Evento eliminado', '2026-12-03')");
        DB::statement('INSERT INTO plan_eventos_sesion VALUES (1, 1), (1, 2), (2, 3), (10, 1), (1, 99)');

        $agenda = $this->agenda([self::clase('08:00-09:00'), self::clase('09:00-10:00'), self::clase('10:00-11:00')], '2026-12-04 08:30');
        self::assertCount(1, $agenda['bloques']);
        self::assertSame(180, $agenda['bloques'][0]['fin'] - $agenda['bloques'][0]['inicio']);
        self::assertSame('En curso según horario', $agenda['bloques'][0]['estado']);
        self::assertStringNotContainsString('Actividad interna', json_encode($agenda));
        self::assertStringNotContainsString('Evento eliminado', json_encode($agenda));
    }
}
