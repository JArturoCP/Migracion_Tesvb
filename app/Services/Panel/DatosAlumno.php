<?php

namespace App\Services\Panel;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Datos del dashboard del ALUMNO (/inicio, vista panel.dashboard.estudiante.inicio). Ver docs/DASHBOARD_ALUMNO.md.
 *
 * Solo lectura y SOLO del alumno de la sesión: el id_alumno lo resuelve App\View\Composers\PanelEstudianteComposer con
 * la ficha verificada del usuario autenticado (DatosEstudiante::ficha); nunca llega de la URL ni del formulario.
 * Caché de 10 minutos por alumno, periodo seleccionado y periodo vigente del horario.
 *
 * Reglas que replica (para que los números coincidan con las pantallas):
 *  - Materias del periodo y promedio por materia: calalumnosController@index (Calificaciones). Cargas con
 *    id_status_materia = 1, validación 2/8/9, sin las materias especiales; promedio = 0 si alguna unidad < 70, si no
 *    redondeo de (suma de unidades / unidades calificadas). La materia 2258 (servicio social) toma cal_servicio_social.
 *  - Tutor: Tutorias_inicioController@index (exp_asigna_alumnos → exp_asigna_tutor → gnral_jefes_periodos del periodo).
 *  - Horario: HorarioEstudianteController@index (periodo VIGENTE por fecha, carrera del alumno).
 */
final class DatosAlumno
{
    private const MINUTOS_CACHE = 10;

    /** Las mismas que excluye la pantalla de Calificaciones (residencia, servicio social, etc.). */
    public const MATERIAS_ESPECIALES = [773, 845, 853, 1160, 1263, 1264, 1265, 1443, 1496, 1502, 1565, 1566, 1567, 1568, 1569, 1571];

    private const MATERIA_SERVICIO_SOCIAL = 2258;

    private const DIAS = [1 => 'LUNES', 2 => 'MARTES', 3 => 'MIÉRCOLES', 4 => 'JUEVES', 5 => 'VIERNES', 6 => 'SÁBADO', 7 => 'DOMINGO'];

    private function __construct(
        private readonly int $idAlumno,
        private readonly int $idCarrera,
        private readonly int $idPeriodo,
        private readonly ?object $periodoHorario,
    ) {
    }

    /** Datos del dashboard del alumno (null si no se pudieron calcular). */
    public static function paraAlumno(int $idAlumno, int $idCarrera, int $idPeriodo): ?array
    {
        if ($idAlumno <= 0) {
            return null;
        }

        try {
            // Periodo vigente por fecha (el que usa la pantalla Mi horario).
            $hoy = now('America/Mexico_City')->toDateString();
            $periodoHorario = DB::table('gnral_periodos')
                ->whereDate('fecha_inicio', '<=', $hoy)->whereDate('fecha_termino', '>=', $hoy)
                ->orderByDesc('fecha_inicio')->orderByDesc('id_periodo')
                ->first(['id_periodo', 'periodo', 'fecha_inicio', 'fecha_termino']);

            return Cache::remember(
                'panel:alumno:fase2:' . $idAlumno . ':periodo:' . $idPeriodo . ':horario:' . ($periodoHorario->id_periodo ?? 0),
                now()->addMinutes(self::MINUTOS_CACHE),
                fn () => (new self($idAlumno, $idCarrera, $idPeriodo, $periodoHorario))->calcular()
            );
        } catch (\Throwable $e) {
            Log::warning('Panel alumno: no se pudieron calcular los datos del dashboard', [
                'periodo' => $idPeriodo,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function calcular(): array
    {
        $materias = [];
        $periodo = null;
        $academicoDisponible = false;
        $tutor = null;
        $tutorDisponible = false;
        if ($this->idPeriodo > 0) {
            try {
                $registroPeriodo = DB::table('gnral_periodos')->where('id_periodo', $this->idPeriodo)->first(['periodo']);
                $periodo = $registroPeriodo->periodo ?? null;
                if ($registroPeriodo !== null) {
                    $materias = $this->materias();
                    $academicoDisponible = true;
                }
            } catch (QueryException) {
                Log::warning('Panel alumno: la consulta del resumen académico falló.');
            }
            try {
                if (isset($registroPeriodo)) {
                    $tutor = $this->tutor();
                    $tutorDisponible = true;
                }
            } catch (QueryException) {
                Log::warning('Panel alumno: la consulta del tutor falló.');
            }
        }
        try {
            $horario = $this->horario();
        } catch (QueryException) {
            Log::warning('Panel alumno: la consulta del horario falló.');
            $horario = ['estado' => 'consulta', 'periodo' => $this->periodoHorario->periodo ?? null, 'clases' => [], 'por_dia' => []];
        }

        $conCalificaciones = array_values(array_filter($materias, fn ($m) => $m['promedio'] !== null));
        $unidades = array_sum(array_column($materias, 'unidades'));
        $calificadas = array_sum(array_column($materias, 'calificadas'));
        $reprobadas = array_sum(array_column($materias, 'reprobadas'));
        $porVerificar = collect($materias)->contains('calificaciones_por_verificar', true);

        return [
            'periodo' => $periodo,
            'academico_disponible' => $academicoDisponible,
            'calificaciones_por_verificar' => $porVerificar,
            'materias' => $materias,
            'creditos' => array_sum(array_column($materias, 'creditos')),
            // Promedio de las materias que ya tienen calificaciones (las que no tienen ninguna no cuentan como 0).
            'promedio' => ! $porVerificar && count($conCalificaciones) > 0
                ? round(array_sum(array_column($conCalificaciones, 'promedio')) / count($conCalificaciones), 1)
                : null,
            'unidades' => [
                'total' => $unidades,
                'calificadas' => $calificadas,
                'aprobadas' => $calificadas - $reprobadas,
                'reprobadas' => $reprobadas,
                'porcentaje' => $unidades > 0 ? round(min($calificadas, $unidades) * 100 / $unidades, 1) : null,
            ],
            'tutor' => $tutor,
            'tutor_disponible' => $tutorDisponible,
            'horario' => $horario,
        ];
    }

    /** Materias del periodo con sus calificaciones por unidad (2 consultas: cargas + calificaciones con IN). */
    private function materias(): array
    {
        $cargas = DB::table('eva_carga_academica as ca')
            ->join('eva_validacion_de_cargas as v', function ($j) {
                $j->on('v.id_alumno', '=', 'ca.id_alumno')->on('v.id_periodo', '=', 'ca.id_periodo');
            })
            ->join('gnral_materias as m', 'm.id_materia', '=', 'ca.id_materia')
            ->join('eva_tipo_curso as tc', 'tc.id_tipo_curso', '=', 'ca.id_tipo_curso')
            ->join('gnral_grupos as g', 'g.id_grupo', '=', 'ca.grupo')
            ->where('ca.id_alumno', $this->idAlumno)
            ->where('ca.id_periodo', $this->idPeriodo)
            ->where('ca.id_status_materia', 1)
            ->whereIn('v.estado_validacion', [2, 8, 9])
            ->whereNotIn('ca.id_materia', self::MATERIAS_ESPECIALES)
            ->distinct()
            ->orderBy('m.nombre')
            ->get(['ca.id_carga_academica', 'ca.id_materia', 'm.nombre', 'm.unidades', 'm.creditos', 'tc.nombre_curso', 'g.grupo']);

        if ($cargas->isEmpty()) {
            return [];
        }

        $calificaciones = DB::table('cal_evaluaciones as e')
            ->leftJoin('cal_unidades as u', 'u.id_unidad', '=', 'e.id_unidad')
            ->whereIn('e.id_carga_academica', $cargas->pluck('id_carga_academica')->all())
            ->orderBy('e.id_unidad')
            ->get(['e.id_carga_academica', 'e.calificacion', 'u.abreviacion'])
            ->groupBy('id_carga_academica');

        $servicioSocial = $cargas->contains('id_materia', self::MATERIA_SERVICIO_SOCIAL)
            ? DB::table('cal_servicio_social')->where('id_alumno', $this->idAlumno)->limit(2)->pluck('calificacion')
            : collect();

        $materias = [];
        foreach ($cargas as $carga) {
            $lista = $calificaciones->get($carga->id_carga_academica, collect());
            $porVerificar = false;
            $porOrdinal = [];
            foreach ($lista as $c) {
                if (! preg_match('/^U([1-9][0-9]*)$/i', trim((string) $c->abreviacion), $p) || (int) $p[1] > (int) $carga->unidades) {
                    $porVerificar = true;

                    continue;
                }
                $porOrdinal[(int) $p[1]][] = $c->calificacion;
            }

            $porUnidad = [];
            foreach ($porOrdinal as $ordinal => $valores) {
                $valor = self::calificacionValida($valores[0]);
                if (count($valores) !== 1 || $valor === null) {
                    $porVerificar = true;

                    continue;
                }
                $porUnidad[$ordinal] = $valor;
            }
            $calificadas = count($porUnidad);
            $reprobadas = count(array_filter($porUnidad, fn ($calificacion) => $calificacion < 70));

            if ((int) $carga->id_materia === self::MATERIA_SERVICIO_SOCIAL) {
                $promedio = $servicioSocial->count() === 1 ? self::calificacionValida($servicioSocial->first()) : null;
                $porVerificar = $porVerificar || ($servicioSocial->isNotEmpty() && $promedio === null);
            } elseif ($porVerificar || $calificadas === 0) {
                $promedio = null;
            } else {
                // Misma fórmula que Calificaciones para evaluaciones válidas no duplicadas.
                $promedio = $reprobadas > 0 ? 0 : (int) round(array_sum($porUnidad) / $calificadas);
            }

            $materias[] = [
                'materia' => (string) $carga->nombre,
                'grupo' => (string) $carga->grupo,
                'curso' => (string) $carga->nombre_curso,
                'unidades' => (int) $carga->unidades,
                'creditos' => (int) $carga->creditos,
                'calificadas' => $calificadas,
                'reprobadas' => $reprobadas,
                'promedio' => $promedio,
                'por_unidad' => $porUnidad,
                'calificaciones_por_verificar' => $porVerificar,
            ];
        }

        return $materias;
    }

    private static function calificacionValida(mixed $valor): ?int
    {
        if ((! is_int($valor) && ! is_string($valor)) || ! preg_match('/\A[0-9]{1,3}\z/', (string) $valor)) {
            return null;
        }

        return (int) $valor <= 100 ? (int) $valor : null;
    }

    /** Tutor del alumno en el periodo (regla de Tutorias_inicioController@index). */
    private function tutor(): ?array
    {
        $fila = DB::table('exp_asigna_alumnos as a')
            ->join('exp_asigna_tutor as t', 't.id_asigna_generacion', '=', 'a.id_asigna_generacion')
            ->join('gnral_jefes_periodos as jp', 'jp.id_jefe_periodo', '=', 't.id_jefe_periodo')
            ->join('gnral_personales as p', 'p.id_personal', '=', 't.id_personal')
            ->join('exp_asigna_generacion as g', 'g.id_asigna_generacion', '=', 'a.id_asigna_generacion')
            ->whereNull('a.deleted_at')
            ->whereNull('t.deleted_at')
            ->where('jp.id_periodo', $this->idPeriodo)
            ->where('a.id_alumno', $this->idAlumno)
            ->orderBy('t.id_asigna_tutor')
            ->first(['p.nombre', 'g.grupo']);

        return $fila ? ['nombre' => (string) $fila->nombre, 'grupo' => $fila->grupo !== null ? (string) $fila->grupo : null] : null;
    }

    /** Clases de la semana en el periodo vigente (regla de HorarioEstudianteController@index), ya agregadas. */
    private function horario(): array
    {
        $vacio = ['estado' => 'periodo', 'periodo' => null, 'clases' => [], 'por_dia' => []];
        if ($this->periodoHorario === null) {
            return $vacio;
        }
        $idPeriodo = (int) $this->periodoHorario->id_periodo;

        $clases = DB::table('eva_carga_academica as c')
            ->join('gnral_materias_perfiles as mp', 'mp.id_materia', '=', 'c.id_materia')
            ->join('gnral_horas_profesores as hp', function ($j) {
                $j->on('hp.id_materia_perfil', '=', 'mp.id_materia_perfil')->on('hp.grupo', '=', 'c.grupo');
            })
            ->join('gnral_horarios as h', 'h.id_horario_profesor', '=', 'hp.id_horario_profesor')
            ->join('gnral_periodo_carreras as pc', 'pc.id_periodo_carrera', '=', 'h.id_periodo_carrera')
            ->join('gnral_materias as m', 'm.id_materia', '=', 'c.id_materia')
            ->join('gnral_personales as p', 'p.id_personal', '=', 'h.id_personal')
            ->join('hrs_rhps as rh', 'rh.id_hrs_profesor', '=', 'hp.id_hrs_profesor')
            ->join('hrs_semanas as s', 's.id_semana', '=', 'rh.id_semana')
            ->leftJoin('hrs_aulas as a', 'a.id_aula', '=', 'rh.id_aula')
            ->where('c.id_alumno', $this->idAlumno)
            ->where('c.id_periodo', $idPeriodo)
            ->where('pc.id_periodo', $idPeriodo)
            ->where('pc.id_carrera', $this->idCarrera)
            ->distinct()
            ->orderBy('s.hora')
            ->get(['c.id_materia', 'c.grupo as id_grupo', 'hp.id_hrs_profesor as id_asignacion',
                'h.id_personal as id_docente', 'h.aprobado', 'rh.id_aula', 'm.nombre as materia', 's.dia', 's.hora', 'a.nombre as aula']);

        $lista = [];
        $porDia = array_fill_keys(array_slice(self::DIAS, 0, 6), 0);
        foreach ($clases as $c) {
            $dia = strtr(mb_strtoupper(trim((string) $c->dia), 'UTF-8'), ['MIERCOLES' => 'MIÉRCOLES', 'SABADO' => 'SÁBADO']);
            $lista[] = [
                'dia' => $dia, 'hora' => (string) $c->hora, 'materia' => (string) $c->materia, 'aula' => $c->aula,
                'id_materia' => $c->id_materia, 'id_grupo' => $c->id_grupo, 'id_asignacion' => $c->id_asignacion,
                'id_docente' => $c->id_docente, 'id_aula' => $c->id_aula, 'aprobado' => (string) $c->aprobado === '1',
            ];
            $porDia[$dia] = ($porDia[$dia] ?? 0) + 1;
        }
        if (($porDia['SÁBADO'] ?? 0) === 0) {
            unset($porDia['SÁBADO']);
        }

        return [
            'estado' => 'disponible',
            'id_periodo' => $idPeriodo,
            'periodo' => $this->periodoHorario->periodo,
            'inicio' => $this->periodoHorario->fecha_inicio,
            'termino' => $this->periodoHorario->fecha_termino,
            'clases' => $lista,
            'por_dia' => $porDia,
        ];
    }

    /** Nombre del día de hoy (zona del TESVB) con el formato de hrs_semanas.dia. */
    public static function diaDeHoy(): string
    {
        return self::DIAS[(int) now('America/Mexico_City')->isoWeekday()];
    }
}
