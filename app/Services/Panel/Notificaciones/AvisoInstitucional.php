<?php

namespace App\Services\Panel\Notificaciones;

use Illuminate\Support\Facades\DB;

final class AvisoInstitucional implements ProveedorNotificaciones
{
    public function clave(): string
    {
        return 'institucional';
    }

    public function requierePeriodoVigente(): bool
    {
        return false;
    }

    public function consultar(ContextoEstudiantil $contexto): array
    {
        // HomeController usa la fila 1 como aviso general para el contexto estudiantil.
        $filas = DB::table('men')->where('id', 1)->limit(2)->pluck('des');
        $texto = trim((string) $filas->first());
        if ($filas->count() !== 1 || $texto === '') {
            return [];
        }

        return [new AvisoEstudiantil(
            clave: 'aviso-general',
            revision: $texto,
            tipo: TipoAviso::Institucional,
            titulo: 'Aviso institucional',
            mensaje: $texto,
            icono: 'conversacion',
            prioridad: 20,
            vigencia: 'mientras_publicado',
        )];
    }
}
