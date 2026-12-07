<?php

namespace App\Services\Panel\Notificaciones;

enum DestinoAviso: string
{
    case Becas = 'beca_estimulo.index';
    case CargaAcademica = 'checar_carga.index';
}
