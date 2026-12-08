<?php

namespace App\Services\Panel\Notificaciones;

use App\Services\AccesoBecas;
use App\Services\ElegibilidadBecas;
use Illuminate\Support\Facades\DB;

final class AvisosBecas implements ProveedorNotificaciones
{
    public function __construct(
        private readonly AccesoBecas $acceso,
        private readonly ElegibilidadBecas $elegibilidad,
    ) {}

    public function clave(): string
    {
        return 'becas';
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

        // El contrato de AccesoBecas requiere una sola convocatoria inequívoca por periodo.
        $convocatorias = DB::table('beca_periodo')->where('id_periodo', $periodo->id)
            ->limit(2)->get(['id_beca_periodo', 'fecha_inicial', 'fecha_final']);
        $convocatoria = $convocatorias->first();
        if ($convocatorias->count() !== 1 || ! $this->acceso->fechaValida($convocatoria->fecha_inicial)
            || ! $this->acceso->fechaValida($convocatoria->fecha_final)
            || $convocatoria->fecha_inicial > $convocatoria->fecha_final
            || $convocatoria->fecha_inicial > $contexto->hoy) {
            return [];
        }

        $solicitudes = DB::table('beca_autorizar')->where('id_alumno', $contexto->idAlumno)
            ->where('id_periodo', $periodo->id)->limit(2)->get(['id_autorizar', 'id_estado']);
        if ($solicitudes->count() > 1) {
            return [];
        }

        if ($solicitudes->isEmpty()) {
            if ($convocatoria->fecha_final < $contexto->hoy
                || ! ($this->elegibilidad->evaluar($contexto->idAlumno, $periodo->id)['elegible'] ?? false)) {
                return [];
            }

            return [new AvisoEstudiantil(
                clave: "convocatoria:{$periodo->id}:{$convocatoria->id_beca_periodo}",
                revision: "{$convocatoria->fecha_inicial}/{$convocatoria->fecha_final}",
                tipo: TipoAviso::Pendiente,
                titulo: 'Convocatoria de estímulo vigente',
                mensaje: 'Puedes consultar la convocatoria y presentar tu solicitud.',
                icono: 'medalla',
                prioridad: 50,
                vigencia: 'ventana_convocatoria',
                accionable: true,
                destino: DestinoAviso::Becas,
                periodo: $periodo->nombre,
                fecha: $convocatoria->fecha_inicial,
                semanticaFecha: 'inicio_programado',
                vigenteHasta: min($periodo->termino, $convocatoria->fecha_final),
            )];
        }

        $solicitud = $solicitudes->first();
        $mensaje = match ((int) $solicitud->id_estado) {
            1, 3 => 'Tu solicitud de estímulo está en revisión.',
            2, 4 => 'Tu solicitud de estímulo fue rechazada.',
            5 => 'Tu solicitud de estímulo tiene autorización definitiva.',
            default => null,
        };
        if ($mensaje === null) {
            return [];
        }

        return [new AvisoEstudiantil(
            clave: "solicitud:{$periodo->id}:{$solicitud->id_autorizar}",
            revision: (string) $solicitud->id_estado,
            tipo: TipoAviso::Estado,
            titulo: 'Solicitud de estímulo',
            mensaje: $mensaje,
            icono: 'medalla',
            prioridad: 40,
            vigencia: 'periodo_academico_vigente',
            destino: DestinoAviso::Becas,
            periodo: $periodo->nombre,
            vigenteHasta: $periodo->termino,
        )];
    }
}
