<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Planeaciones (traído de NuevosModulosTesvb) lee de la sesión id_docente, id_periodo, id_carrera e
 * id_periodo_carrera, que en su sistema original llenaba su propio login. Aquí se llenan en cada petición
 * a partir de la sesión del sistema: el periodo es el que el usuario eligió en el selector (periodotrabaja).
 */
class SesionPlaneaciones
{
    public function handle(Request $request, Closure $next)
    {
        $sesion = $request->session();

        $idDocente = $sesion->get('id_docente')
            ?: DB::table('gnral_personales')->where('tipo_usuario', Auth::id())->value('id_personal');

        $idPeriodo = $sesion->get('periodotrabaja') ?: $sesion->get('periodo_actual')
            ?: DB::table('gnral_periodos')->whereDate('fecha_inicio', '<=', now())
                ->whereDate('fecha_termino', '>=', now())->value('id_periodo');

        $idCarrera = $sesion->get('id_carrera')
            ?: ($idDocente && $idPeriodo
                ? DB::table('gnral_jefes_periodos')->where('id_periodo', $idPeriodo)->where('id_personal', $idDocente)->value('id_carrera')
                : null);

        $sesion->put([
            'id_docente' => $idDocente,
            'id_periodo' => $idPeriodo,
            'id_carrera' => $idCarrera,
            'id_periodo_carrera' => DB::table('gnral_periodo_carreras')
                ->where('id_periodo', $idPeriodo)->where('id_carrera', $idCarrera)->get(['id_periodo_carrera']),
        ]);

        return $next($request);
    }
}
