<?php

namespace App\Support;

/**
 * Reemplazo de brian2694/laravel-toastr para los módulos de NuevosModulosTesvb: Toastr::success('…') deja el
 * aviso en la sesión (flash) y la vista lo muestra con TNotify (public/js/tesvb-notify.js), igual que el
 * resto del panel. Misma firma: success|warning|error|info($mensaje, $titulo = null, $opciones = []).
 */
class Toastr
{
    /** Las vistas originales imprimían {!! Toastr::message() !!}; ahora lo hace partials.panel.avisos_modulos. */
    public static function message(): string
    {
        return '';
    }

    public static function __callStatic(string $tipo, array $argumentos)
    {
        $tipo = in_array($tipo, ['success', 'warning', 'error', 'info'], true) ? $tipo : 'info';
        $mensaje = trim(($argumentos[1] ?? '') . ' ' . ($argumentos[0] ?? ''));
        $avisos = session('modulos_avisos', []);
        $avisos[] = [$tipo, $mensaje];
        session()->flash('modulos_avisos', $avisos);
    }
}
