<?php

namespace App\Services\Panel\Notificaciones;

final readonly class ContextoEstudiantil
{
    public function __construct(
        public int $idAlumno,
        public string $cuenta,
        public string $hoy,
        public ?PeriodoVigente $periodo,
    ) {}
}
