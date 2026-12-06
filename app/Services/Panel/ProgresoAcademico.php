<?php

namespace App\Services\Panel;

use App\Services\TemaCarreraResolver;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class ProgresoAcademico
{
    private const INICIO_HISTORIAL = 20;

    // Candidatos del documento histórico. El ID solo no identifica el requisito.
    private const EXCLUSIONES_HISTORICAS = [773, 817, 845, 853, 1160, 1263, 1264, 1265, 1443, 1496, 1502, 1565, 1566, 1567, 1568, 1569, 1571, 2516, 2517, 2614, 2250, 2258];

    public function __construct(private readonly TemaCarreraResolver $carreras) {}

    public function paraFichaVerificada(object $ficha): array
    {
        $alumno = (int) $ficha->id_alumno;
        $hoy = now('America/Mexico_City')->toDateString();
        $complementarios = $this->complementarios($alumno);
        $promedio = $academicos = $plan = null;
        $estado = 'Por verificar';
        $motivoHistorial = $motivoPlan = 'sin_corte';
        $sinPeriodosPrevios = null;

        try {
            // Home inicializa el corte institucional con el último periodo iniciado.
            $corte = (int) DB::table('gnral_periodos')->whereDate('fecha_inicio', '<=', $hoy)
                ->orderByDesc('fecha_inicio')->orderByDesc('id_periodo')->value('id_periodo');
            if ($corte > 0) {
                $cargas = $this->cargas($alumno, $corte);
                try {
                    [$plan, $motivoPlan] = $this->plan($cargas, $ficha);
                } catch (QueryException) {
                    $motivoPlan = 'consulta';
                }

                $sinPeriodosPrevios = ! $cargas->contains(fn ($c) => (int) $c->id_periodo < $corte)
                    && ! DB::table('eva_carga_academica')->where('id_alumno', $alumno)->where('id_periodo', '<', $corte)->exists()
                    && ! DB::table('eva_validacion_de_cargas')->where('id_alumno', $alumno)->where('id_periodo', '<', $corte)->exists();
                [$promedio, $academicos, $estado, $motivoHistorial] = $this->historial($alumno, $corte, $hoy, $cargas, $sinPeriodosPrevios, $plan);
            }
        } catch (QueryException) {
            $estado = 'No se pudo consultar la trayectoria.';
            $motivoHistorial = 'consulta';
            if ($motivoPlan === 'sin_corte') {
                $motivoPlan = 'consulta';
            }
        }

        $requisitoAcademico = $plan['academicos'] ?? null;
        $requisitoComplementario = $plan['complementarios'] ?? null;
        $requisitoTotal = $requisitoAcademico === null ? null : $requisitoAcademico + $requisitoComplementario;
        $total = $academicos === null || $complementarios['acreditados'] === null
            ? null
            : $academicos + $complementarios['acreditados'];
        $avanceVerificado = $total !== null && $requisitoTotal !== null
            && $academicos <= $requisitoAcademico && $complementarios['acreditados'] <= $requisitoComplementario;

        return [
            'promedio' => $promedio,
            'estado' => $estado,
            'motivo_historial' => $motivoHistorial,
            'motivo_plan' => $motivoPlan,
            'sin_periodos_previos' => $sinPeriodosPrevios,
            'academicos' => $academicos,
            'complementarios' => $complementarios,
            'total' => $total,
            'requisito_academico' => $requisitoAcademico,
            'requisito_complementario' => $requisitoComplementario,
            'requisito_total' => $requisitoTotal,
            'restantes' => $avanceVerificado ? $requisitoTotal - $total : null,
            'porcentaje' => $avanceVerificado ? round($total * 100 / $requisitoTotal, 2) : null,
        ];
    }

    private function cargas(int $alumno, int $corte): Collection
    {
        $validaciones = DB::table('eva_validacion_de_cargas')->where('id_alumno', $alumno)
            ->selectRaw('id_periodo, MAX(CASE WHEN estado_validacion IN (2,8,9,10) THEN 1 ELSE 0 END) AS validada')
            ->groupBy('id_periodo');
        $eliminadas = DB::table('cal_eliminacion_materia')->select('id_carga_academica')->distinct()
            ->whereIn('id_carga_academica', DB::table('eva_carga_academica')->where('id_alumno', $alumno)->select('id_carga_academica'));

        return DB::table('eva_carga_academica as c')
            ->joinSub($validaciones, 'v', 'v.id_periodo', '=', 'c.id_periodo')
            ->leftJoinSub($eliminadas, 'e', 'e.id_carga_academica', '=', 'c.id_carga_academica')
            ->leftJoin('gnral_materias as m', 'm.id_materia', '=', 'c.id_materia')
            ->leftJoin('gnral_periodos as p', 'p.id_periodo', '=', 'c.id_periodo')
            ->where('c.id_alumno', $alumno)->where('c.id_status_materia', 1)->where('c.id_periodo', '<=', $corte)
            ->get(['c.id_carga_academica', 'c.id_materia', 'c.id_periodo', 'v.validada', 'p.fecha_inicio',
                'm.id_reticula', 'm.clave', 'm.unidades', 'm.creditos', 'e.id_carga_academica as eliminada']);
    }

    private function plan(Collection $cargas, object $ficha): array
    {
        $reticulas = $cargas->filter(fn ($c) => $c->validada && $c->eliminada === null
            && self::esOrdinaria(self::clave($c)) && ! $this->esClaveEspecialDeCatalogo(self::clave($c)))
            ->pluck('id_reticula')->unique()->values();
        if ($reticulas->isEmpty() || $reticulas->contains(fn ($id) => (int) $id <= 0)) {
            return [null, 'sin_reticula'];
        }

        $carrera = $this->carreras->paraCarrera($ficha->id_carrera, $ficha->carrera ?? null);
        if (! $carrera['matched']) {
            return [null, 'reticula_no_conciliada'];
        }
        $claves = DB::table('gnral_reticulas')->whereIn('id_reticula', $reticulas)
            ->where('id_carrera', $carrera['career_id'])->pluck('clave');
        if ($claves->count() !== $reticulas->count()) {
            return [null, 'reticula_no_conciliada'];
        }
        $claves = $claves->map(fn ($clave) => strtoupper(trim((string) $clave)))->unique();
        if ($claves->count() !== 1) {
            return [null, 'reticulas_multiples'];
        }

        $clave = $claves->first();
        $programas = config('tesvb_creditos.programas', []);
        if (! in_array($clave, $programas[$carrera['key']] ?? [], true)) {
            return [null, 'requisito_sin_confirmar'];
        }
        $requisitos = config('tesvb_creditos.requisitos', []);

        return [[...$requisitos, 'clave' => $clave, 'reticulas' => $reticulas], null];
    }

    private function historial(int $alumno, int $corte, string $hoy, Collection $cargas, bool $sinPeriodosPrevios, ?array $plan): array
    {
        $historicas = $cargas->filter(fn ($c) => (int) $c->id_periodo < $corte);
        $vigentes = $historicas->filter(fn ($c) => $c->validada && $c->eliminada === null);
        if ($vigentes->contains(fn ($c) => (int) $c->id_periodo < self::INICIO_HISTORIAL)) {
            return [null, null, 'Por verificar', 'historial_anterior'];
        }
        if ($vigentes->contains(fn ($c) => $c->fecha_inicio === null || $c->fecha_inicio > $hoy)) {
            return [null, null, 'Por verificar', 'periodo_inconsistente'];
        }

        $elegidas = collect();
        foreach ($historicas->groupBy('id_materia') as $intentos) {
            $ultimoPeriodo = $intentos->max('id_periodo');
            $ultimos = $intentos->where('id_periodo', $ultimoPeriodo);
            $vigentes = $ultimos->filter(fn ($c) => $c->validada && $c->eliminada === null);
            if ($vigentes->isNotEmpty() && $ultimos->count() > 1) {
                return [null, null, 'Por verificar', 'intentos_duplicados'];
            }
            if ($vigentes->isNotEmpty()) {
                $elegidas->push($vigentes->first());
            }
        }

        $notas = DB::table('cal_evaluaciones as e')->leftJoin('cal_unidades as u', 'u.id_unidad', '=', 'e.id_unidad')
            ->whereIn('e.id_carga_academica', $elegidas->pluck('id_carga_academica'))
            ->get(['e.id_carga_academica', 'e.calificacion', 'u.abreviacion'])->groupBy('id_carga_academica');

        $residencia = $this->resultadoRegistrado('cal_residencia', $alumno, 'RES-0001', $hoy);
        $servicio = $this->resultadoRegistrado('cal_servicio_social', $alumno, 'SSC-0001', $hoy);
        if ($residencia === false || $servicio === false) {
            return [null, null, 'Por verificar', 'requisito_inconsistente'];
        }
        $claves = [];
        $resultados = [];
        $creditos = 0;

        foreach ($elegidas as $carga) {
            $clave = self::clave($carga);
            if ($this->esClaveEspecialDeCatalogo($clave)) {
                $clave = $plan !== null && $plan['reticulas']->contains($carga->id_reticula)
                    ? config('tesvb_creditos.claves_catalogo.'.$plan['clave'].'.'.$clave)
                    : null;
                if ($clave === null) {
                    return [null, null, 'Por verificar', 'requisito_inconsistente'];
                }
            }
            $evaluaciones = $notas->get($carga->id_carga_academica, collect());
            if ($clave === 'ACC-0001') {
                continue; // El bloque se acredita mediante el registro ACA.
            }
            if (! self::esOrdinaria($clave)) {
                // El acta individual tiene precedencia. Sin ella, el fallback por carga no concilia PDF y Excel.
                if ($evaluaciones->isNotEmpty() && (self::esResidencia($clave) ? $residencia : $servicio) === null) {
                    return [null, null, 'Por verificar', 'requisito_sin_acta'];
                }

                continue;
            }
            if ($clave === '' || isset($claves[$clave]) || in_array((int) $carga->id_materia, self::EXCLUSIONES_HISTORICAS, true)) {
                return [null, null, 'Por verificar', 'materia_inconsistente'];
            }
            $claves[$clave] = true;
            $promedio = $this->notaMateria((int) $carga->unidades, $evaluaciones);
            if ($promedio === null || (! is_numeric($carga->creditos) || $carga->creditos < 0)) {
                return [null, null, 'Por verificar', 'evaluaciones_inconsistentes'];
            }
            $resultados[] = $promedio;
            $creditos += $promedio >= 70 ? (int) $carga->creditos : 0;
        }

        foreach ([$residencia, $servicio] as $resultado) {
            if ($resultado !== null) {
                $resultados[] = $resultado;
                $creditos += $resultado >= 70 ? 10 : 0;
            }
        }

        if ($resultados !== []) {
            if ($corte < self::INICIO_HISTORIAL) {
                return [null, null, 'Por verificar', 'corte_fuera_del_historial'];
            }

            return [number_format(array_sum($resultados) / count($resultados), 2, '.', ''), $creditos, 'Verificado', null];
        }

        return [null, 0, 'Sin información disponible', $sinPeriodosPrevios ? 'sin_historial_previo' : 'sin_resultados'];
    }

    private function notaMateria(int $unidades, Collection $evaluaciones): ?int
    {
        if ($unidades <= 0 || $evaluaciones->count() !== $unidades) {
            return null;
        }
        $notas = [];
        foreach ($evaluaciones as $evaluacion) {
            $nota = self::nota($evaluacion->calificacion);
            if (! preg_match('/\AU([1-9]\d*)\z/i', trim((string) $evaluacion->abreviacion), $unidad)
                || (int) $unidad[1] > $unidades || isset($notas[(int) $unidad[1]]) || $nota === null) {
                return null;
            }
            $notas[(int) $unidad[1]] = $nota;
        }

        return min($notas) >= 70 ? (int) round(array_sum($notas) / $unidades) : 0;
    }

    /** null: sin cierre registrado; false: registro inconsistente. */
    private function resultadoRegistrado(string $tabla, int $alumno, string $clave, string $hoy): int|false|null
    {
        $registros = DB::table($tabla)->where('id_alumno', $alumno)->limit(2)->get(['calificacion', 'clave', 'fecha_termino']);
        if ($registros->isEmpty()) {
            return null;
        }

        $registro = $registros->first();
        if ($registros->count() !== 1 || $registro->clave !== $clave) {
            return false;
        }
        $fecha = trim((string) $registro->fecha_termino);
        if ($registro->calificacion === null && $fecha === '') {
            return null;
        }
        if (! preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $fecha, $partes)
            || ! checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1])) {
            return false;
        }

        return $fecha > $hoy ? null : (self::nota($registro->calificacion) ?? false);
    }

    private static function nota(mixed $valor): ?int
    {
        $nota = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100]]);

        return $nota === false ? null : $nota;
    }

    private static function clave(object $carga): string
    {
        return strtoupper(trim((string) $carga->clave));
    }

    private static function esResidencia(string $clave): bool
    {
        return in_array($clave, ['RES-001', 'RES-0001'], true);
    }

    private static function esOrdinaria(string $clave): bool
    {
        return ! self::esResidencia($clave) && ! in_array($clave, ['SSC-0001', 'ACC-0001'], true);
    }

    private function esClaveEspecialDeCatalogo(string $clave): bool
    {
        foreach (config('tesvb_creditos.claves_catalogo', []) as $claves) {
            if (isset($claves[$clave])) {
                return true;
            }
        }

        return false;
    }

    private function complementarios(int $alumno): array
    {
        try {
            $registros = DB::table('cal_actividades_complementarias')->where('id_alumno', $alumno)
                ->limit(2)->get(['cal', 'clave']);
        } catch (QueryException) {
            return ['acreditados' => null, 'estado' => 'No se pudo consultar la acreditación.', 'motivo' => 'consulta'];
        }
        if ($registros->isEmpty()) {
            return ['acreditados' => 0, 'estado' => 'Sin acreditación registrada', 'motivo' => 'sin_registro'];
        }

        $registro = $registros->first();
        if ($registros->count() !== 1 || $registro->cal !== 'ACA' || $registro->clave !== 'ACC-0001') {
            return ['acreditados' => null, 'estado' => 'Acreditación por verificar', 'motivo' => 'registro_inconsistente'];
        }

        return ['acreditados' => 5, 'estado' => 'Acreditación registrada', 'motivo' => null];
    }
}
