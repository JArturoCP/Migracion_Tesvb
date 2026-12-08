<?php

namespace App\Http\Controllers;

use App\Services\Panel\DatosEstudiante;
use App\Services\Panel\Notificaciones\ServicioNotificaciones;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

final class NotificacionesEstudiantilesController extends Controller
{
    public function __invoke(
        Request $request,
        DatosEstudiante $estudiantes,
        ServicioNotificaciones $notificaciones,
    ): JsonResponse {
        $usuario = $request->user();
        $idUsuario = (string) $usuario->getAuthIdentifier();
        $sesion = $request->session();
        $periodo = filter_var($sesion->get('periodo_actual'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($sesion->get('palumno') !== true || (string) $sesion->get('usuario_alumno') !== $idUsuario || $periodo === false) {
            return $this->sinContexto();
        }

        try {
            $ficha = $estudiantes->ficha($usuario, propagarError: true);
        } catch (QueryException $error) {
            Log::warning('No se pudo resolver el contexto de notificaciones estudiantiles.', ['tipo' => $error::class]);

            return response()->json(['estado' => 'no_disponible'], 503);
        }

        if ($ficha === null || (int) $ficha->id_carrera <= 0 || ! is_string($ficha->cuenta) || trim($ficha->cuenta) === ''
            || $sesion->get('usuario') !== $ficha->cuenta) {
            return $this->sinContexto();
        }

        return response()->json(
            $notificaciones->consultar($idUsuario, (int) $ficha->id_alumno, $ficha->cuenta, $periodo),
        );
    }

    private function sinContexto(): JsonResponse
    {
        return response()->json(['estado' => 'contexto_no_valido'], 403);
    }
}
