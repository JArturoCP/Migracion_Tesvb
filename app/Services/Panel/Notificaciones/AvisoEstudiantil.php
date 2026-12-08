<?php

namespace App\Services\Panel\Notificaciones;

final readonly class AvisoEstudiantil
{
    public function __construct(
        public string $clave,
        public string $revision,
        public TipoAviso $tipo,
        public string $titulo,
        public string $mensaje,
        public string $icono,
        public int $prioridad,
        public string $vigencia,
        public bool $accionable = false,
        public ?DestinoAviso $destino = null,
        public ?string $periodo = null,
        public ?string $fecha = null,
        public ?string $semanticaFecha = null,
        public ?string $vigenteHasta = null,
    ) {}
}
