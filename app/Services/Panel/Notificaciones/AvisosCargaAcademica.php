<?php

namespace App\Services\Panel\Notificaciones;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class AvisosCargaAcademica implements ProveedorNotificaciones
{
    public function clave(): string
    {
        return 'carga_academica';
    }

    public function requierePeriodoVigente(): bool
    {
        return true;
    }

    public function consultar(ContextoEstudiantil $contexto): array
    {
        $periodo = $contexto->periodo;
        if ($periodo === null) {
            return [];
        }

        $filas = DB::table('eva_validacion_de_cargas')->where('id_alumno', $contexto->idAlumno)
            ->where('id_periodo', $periodo->id)->limit(2)->get(['estado_validacion', 'descripcion']);
        if ($filas->count() !== 1) {
            return [];
        }

        $fila = $filas->first();
        $estado = (int) $fila->estado_validacion;
        $observacion = Str::upper(Str::squish(Str::ascii((string) $fila->descripcion)));
        $requiereRevision = $estado === 3 && config('notificaciones_estudiantiles.observaciones_carga') === true
            && $observacion !== '' && $observacion !== 'PERMISO DE MODIFICAR';
        if (! in_array($estado, [2, 8, 9], true) && ! $requiereRevision) {
            return [];
        }

        // /checar_carga todavía resuelve la ficha por cuenta de sesión con la colación de la BD.
        $fichasDestino = DB::table('gnral_alumnos')->where('cuenta', $contexto->cuenta)->limit(2)->pluck('id_alumno');
        if ($fichasDestino->count() !== 1 || (int) $fichasDestino->first() !== $contexto->idAlumno
            || ! DB::table('eva_carga_academica')->where('id_alumno', $contexto->idAlumno)
                ->where('id_periodo', $periodo->id)->where('id_status_materia', 1)->exists()) {
            return [];
        }

        return [new AvisoEstudiantil(
            clave: "carga:{$periodo->id}",
            revision: $requiereRevision ? "observaciones:{$observacion}" : (string) $estado,
            tipo: $requiereRevision ? TipoAviso::Pendiente : TipoAviso::Estado,
            titulo: $requiereRevision ? 'Revisa tu carga académica' : 'Carga académica autorizada',
            mensaje: $requiereRevision
                ? 'Consulta las observaciones de tu carga antes de volver a enviarla.'
                : 'Tu carga académica está autorizada para el periodo vigente.',
            icono: 'formularios',
            prioridad: $requiereRevision ? 60 : 30,
            vigencia: 'periodo_academico_vigente',
            accionable: $requiereRevision,
            destino: DestinoAviso::CargaAcademica,
            periodo: $periodo->nombre,
            vigenteHasta: $periodo->termino,
        )];
    }
}
