<?php

namespace App\Services\Panel\Notificaciones;

interface ProveedorNotificaciones
{
    public function clave(): string;

    public function requierePeriodoVigente(): bool;

    /** @return list<AvisoEstudiantil> */
    public function consultar(ContextoEstudiantil $contexto): array;
}
