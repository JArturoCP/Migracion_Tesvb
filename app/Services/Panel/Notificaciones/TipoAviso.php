<?php

namespace App\Services\Panel\Notificaciones;

enum TipoAviso: string
{
    case Institucional = 'aviso_institucional';
    case Estado = 'estado_actual';
    case Pendiente = 'pendiente';
    case Acontecimiento = 'acontecimiento';
}
