<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class CreditosComplementarios
{
    public static function porAlumno(): Builder
    {
        $acreditadas = DB::table('actcomple_registro_alumnos as r')
            ->join('actcomple_docente_actividad as d', 'd.id_docente_actividad', '=', 'r.id_docente_actividad')
            ->join('actividades_complementarias as a', 'a.id_actividad_comple', '=', 'd.id_actividad_comple')
            ->join('actcomple_registros_coordinadores as p', 'p.id_docente_actividad', '=', 'd.id_docente_actividad')
            ->join('gnral_periodo_carreras as pc', function ($join) {
                $join->on('pc.id_periodo_carrera', '=', 'p.id_periodo_carrera')
                    ->on('pc.id_periodo', '=', 'r.id_periodo');
            })
            ->join('actcomple_evidencias_alumno as e', 'e.id_registro_alumno', '=', 'r.id_registro_alumno')
            ->leftJoin('actcomple_evaluaciones as ev', 'ev.id_evidencia_alumno', '=', 'e.id_evidencia_alumno')
            ->where('r.liberacion', 1)
            ->where('p.estado_evidencias', 2)
            ->where('p.no_evidencias', '>', 0)
            ->groupBy('r.id_registro_alumno', 'r.cuenta', 'a.creditos')
            ->havingRaw('MIN(COALESCE(ev.estado, 0)) = ?', [1])
            ->havingRaw('COUNT(DISTINCT CASE WHEN ev.calificacion IS NOT NULL THEN e.numero_evidencias END) >= MAX(p.no_evidencias)')
            ->havingRaw('ROUND(AVG(ev.calificacion)) >= ?', [70])
            ->selectRaw('r.cuenta, a.creditos, ROUND(AVG(ev.calificacion)) AS promedio');

        return DB::table('gnral_alumnos as alumno')
            ->joinSub($acreditadas, 'acreditadas', 'acreditadas.cuenta', '=', 'alumno.cuenta')
            ->groupBy('alumno.id_alumno', 'alumno.cuenta', 'alumno.nombre', 'alumno.apaterno', 'alumno.amaterno')
            ->select('alumno.id_alumno', 'alumno.cuenta', 'alumno.nombre', 'alumno.apaterno', 'alumno.amaterno')
            ->selectRaw('SUM(acreditadas.creditos) AS creditos, ROUND(AVG(acreditadas.promedio)) AS promedio');
    }
}
