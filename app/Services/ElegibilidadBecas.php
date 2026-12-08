<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

final class ElegibilidadBecas
{
    public function __construct(private readonly AccesoBecas $acceso)
    {
    }

    public function vulnerabilidad(int $alumno, int $periodo): ?object
    {
        $filas = DB::table('beca_vulnerabilidad')->where('id_alumno', $alumno)
            ->where('id_periodo', $periodo)->limit(2)->get(['id_estado']);

        return $filas->count() === 1 && in_array((int) $filas->first()->id_estado, [1, 2, 3], true)
            ? $filas->first() : null;
    }

    public function semestre(int $alumno, int $periodo): ?int
    {
        $filas = DB::table('eva_semestre_alumno as expediente')
            ->join('gnral_semestres as semestre', 'semestre.id_semestre', '=', 'expediente.id_semestre')
            ->where('expediente.id_alumno', $alumno)->where('expediente.id_periodo', $periodo)
            ->limit(2)->pluck('expediente.id_semestre');

        return $filas->count() === 1 && (int) $filas->first() > 0 ? (int) $filas->first() : null;
    }

    public function calcular(int $alumno, int $periodo, int $vulnerabilidad): array
    {
        $docentes = DB::select('
            SELECT DISTINCT gnral_materias.id_materia,
                   gnral_materias.nombre AS materias, gnral_materias.unidades,
                   eva_tipo_curso.nombre_curso,
                   eva_carga_academica.id_carga_academica, eva_carga_academica.grupo,
                   gnral_materias.id_semestre, gnral_materias.creditos,
                   eva_status_materia.nombre_status
            FROM gnral_materias, eva_status_materia, eva_tipo_curso, gnral_grupos,
                 eva_carga_academica, gnral_periodos, gnral_alumnos, eva_validacion_de_cargas
            WHERE eva_carga_academica.id_materia        = gnral_materias.id_materia
              AND eva_carga_academica.id_status_materia = eva_status_materia.id_status_materia
              AND eva_carga_academica.id_tipo_curso     = eva_tipo_curso.id_tipo_curso
              AND eva_carga_academica.id_periodo        = gnral_periodos.id_periodo
              AND eva_carga_academica.grupo             = gnral_grupos.id_grupo
              AND eva_carga_academica.id_alumno         = gnral_alumnos.id_alumno
              AND gnral_periodos.id_periodo             = ?
              AND gnral_alumnos.id_alumno               = eva_validacion_de_cargas.id_alumno
              AND gnral_periodos.id_periodo             = eva_validacion_de_cargas.id_periodo
              AND eva_validacion_de_cargas.estado_validacion IN (2,8,9)
              AND eva_validacion_de_cargas.id_alumno    = ?
              AND eva_status_materia.id_status_materia  = 1
        ', [$periodo, $alumno]);

        $cargasActivas = DB::table('eva_carga_academica')->where('id_alumno', $alumno)
            ->where('id_periodo', $periodo)->where('id_status_materia', 1)->count();
        $completo = $cargasActivas === count($docentes) && $cargasActivas === count(array_unique(array_column($docentes, 'id_materia')));
        $array_materias = [];
        $mayor_unidades = 0;
        $servicio_s = 0;
        $suma = 0;
        $sumativas = 0;
        $reprobadas = false;

        $notas = DB::table('cal_evaluaciones')->whereIn('id_carga_academica', array_column($docentes, 'id_carga_academica'))
            ->orderBy('id_unidad')->get(['id_carga_academica', 'id_evaluacion', 'calificacion', 'id_unidad', 'esc'])
            ->groupBy('id_carga_academica');

        foreach ($docentes as $carga) {
            $calificaciones = $notas->get($carga->id_carga_academica, collect());
            $esServicio = (int) $carga->id_materia === 2258;
            $unidades = (int) $carga->unidades;
            if ($esServicio) {
                $actas = DB::table('cal_servicio_social')->where('id_alumno', $alumno)->limit(2)->pluck('calificacion');
                if ($actas->isEmpty()) {
                    continue; // El cálculo del módulo omite servicio social sin acta.
                }
                $servicio_s = 2;
                $promedio = $actas->count() === 1 ? $this->nota($actas->first()) : null;
            } else {
                $validas = $calificaciones->map(fn ($nota) => $this->nota($nota->calificacion));
                $promedio = $unidades > 0 && $validas->count() === $unidades
                    && $calificaciones->unique('id_unidad')->count() === $unidades && ! $validas->containsStrict(null)
                    && $calificaciones->every(fn ($nota) => (int) $nota->id_unidad > 0)
                    ? ($validas->min() < 70 ? 0 : (int) round($validas->sum() / $unidades))
                    : null;
            }

            $reprobada = $calificaciones->contains(fn ($nota) => ($this->nota($nota->calificacion) ?? 100) < 70);
            $esc = $reprobada || $calificaciones->contains(fn ($nota) => (int) $nota->esc === 1);
            $reprobadas = $reprobadas || $reprobada || ($esServicio && $promedio !== null && $promedio < 70);
            $sumativas += (int) $esc;
            $completo = $completo && $promedio !== null;
            $suma += $promedio ?? 0;
            $mayor_unidades = max($mayor_unidades, $unidades);
            $array_materias[] = [
                'id_materia' => $carga->id_materia, 'id_semestre' => $carga->id_semestre,
                'curso' => $carga->nombre_curso, 'materia' => $carga->materias, 'unidades' => $unidades,
                'promedio' => $promedio ?? 0, 'reprobada' => $reprobada, 'esc_alumno' => $esc,
                'calificaciones' => $calificaciones->map(fn ($nota) => [
                    'id_evaluacion' => $nota->id_evaluacion, 'calificacion' => $nota->calificacion, 'id_unidad' => $nota->id_unidad,
                ])->all(),
            ];
        }

        $completo = $completo && $array_materias !== [];
        $promedio_final = $array_materias === [] ? 0 : number_format(round($suma / count($array_materias), 2), 2, '.', '');
        $esVulnerable = in_array($vulnerabilidad, [1, 2], true);
        $minimo = $esVulnerable ? 90 : 95;
        $descuento_estimulo = 4;
        if ($completo && ! $reprobadas) {
            if ($promedio_final >= $minimo && $promedio_final <= 100 && $sumativas <= 1) {
                $descuento_estimulo = $sumativas === 0 ? 1 : 2;
            } elseif ($promedio_final >= ($minimo - 5) && $promedio_final < $minimo && $sumativas === 0) {
                $descuento_estimulo = 3;
            }
        }

        return compact('array_materias', 'mayor_unidades', 'servicio_s', 'promedio_final', 'descuento_estimulo', 'completo');
    }

    public function evaluar(int $alumno, int $periodo): ?array
    {
        $vulnerabilidad = $this->vulnerabilidad($alumno, $periodo);
        $semestre = $this->semestre($alumno, $periodo);
        if ($vulnerabilidad === null || $semestre === null || ! $this->acceso->cargaAutorizada($alumno, $periodo)) {
            return null;
        }

        $estimulo = $this->calcular($alumno, $periodo, (int) $vulnerabilidad->id_estado);
        if (! $estimulo['completo'] || ! $this->periodoAnteriorVerificable($periodo)) {
            return null;
        }

        return [
            'semestre' => $semestre,
            'promedio' => $estimulo['promedio_final'],
            'descuento' => $estimulo['descuento_estimulo'],
            'elegible' => $estimulo['descuento_estimulo'] !== 4
                && $this->esAlumnoRegular($alumno) && ! $this->tieneSancion($alumno, $periodo),
        ];
    }

    private function periodoAnteriorVerificable(int $periodo): bool
    {
        $inicio = DB::table('gnral_periodos')->where('id_periodo', $periodo)->value('fecha_inicio');
        if (! $this->acceso->fechaValida($inicio)) {
            return false;
        }

        $anterior = DB::table('gnral_periodos')->where('fecha_inicio', '<', $inicio)
            ->orderByDesc('fecha_inicio')->limit(2)->get(['id_periodo', 'fecha_inicio']);

        // Se conserva la regla de sanciones del sistema sólo cuando el vecino por ID
        // coincide inequívocamente con el periodo anterior por fecha.
        return $anterior->isNotEmpty() && (int) $anterior->first()->id_periodo === $periodo - 1
            && $this->acceso->fechaValida($anterior->first()->fecha_inicio)
            && $anterior->first()->fecha_inicio !== $anterior->get(1)?->fecha_inicio;
    }

    private function nota(mixed $valor): ?int
    {
        $nota = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100]]);

        return $nota === false ? null : $nota;
    }

    private function esAlumnoRegular(int $id_alumno): bool
    {
        $reprobadas = DB::selectOne("
            SELECT COUNT(ce.id_evaluacion) AS total
            FROM cal_evaluaciones ce
            JOIN eva_carga_academica eca ON eca.id_carga_academica = ce.id_carga_academica
            JOIN eva_validacion_de_cargas evc
                ON evc.id_alumno  = eca.id_alumno
               AND evc.id_periodo = eca.id_periodo
            JOIN gnral_periodos gp ON gp.id_periodo = evc.id_periodo
            WHERE eca.id_alumno = ?
              AND eca.id_status_materia = 1
              AND evc.estado_validacion IN (2,8,9,10)
              AND gp.id_periodo >= 20
              AND eca.id_materia NOT IN (773,817,845,853,1160,1263,1264,1265,
                                         1443,1496,1565,1566,1567,1568,1569,
                                         1571,2516,2517,2614,2250)
              AND ce.calificacion < 70
        ", [$id_alumno]);

        // Si total = 0 → no tiene ninguna reprobada/NA → es regular
        return $reprobadas->total == 0;
    }


    private function tieneSancion(int $id_alumno, int $id_periodo): bool
    {
        $periodo_anterior = $id_periodo - 1;

        $adeudo_depto = DB::selectOne("
            SELECT COUNT(id_adeudo_departamento) AS total
            FROM adeudo_departamento
            WHERE id_alumno  = ?
              AND id_periodo = ?
        ", [$id_alumno, $periodo_anterior]);

        if ($adeudo_depto->total > 0) {
            return true;
        }

        $adeudo_carrera = DB::selectOne("
            SELECT COUNT(id_adeudo_carrera) AS total
            FROM adeudo_carrera
            WHERE id_alumno  = ?
              AND id_periodo = ?
        ", [$id_alumno, $periodo_anterior]);

        return $adeudo_carrera->total > 0;
    }
}
