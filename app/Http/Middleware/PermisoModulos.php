<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Sustituye al middleware "permission:" de spatie/laravel-permission que usan los controladores de los
 * módulos traídos de NuevosModulosTesvb (Planeaciones e Investigación); está registrado con el mismo alias
 * en bootstrap/app.php y se resuelve con los roles de la sesión del sistema:
 *  - jefe de división y desarrollo académico: todo (catálogos, asignaciones, comités, resultados);
 *  - docentes: lo suyo (temarios, unidades, subtemas, encabezados y planeaciones; protocolos, actividades,
 *    productos, informes, sus evaluaciones asignadas y la consulta de convocatorias). Los controladores ya
 *    filtran cada consulta por el docente de la sesión.
 * Uso igual que en spatie: 'permission:Permiso A|Permiso B' (basta con uno).
 */
class PermisoModulos
{
    private const DOCENTE = [
        // Planeaciones
        '/^planeacion (ver|crear|editar|borrar) planeacion$/i',
        '/^(ver|crear|editar|borrar)-plan_(temario|unidad|subtema|encabezado)$/i',
        // Investigación
        '/^(ver|crear|editar|borrar)-(investigacion-protocolo|actividad)$/i',
        '/^investigacion (ver|crear|editar|borrar) (protocolo|producto protocolo|informe|evaluacion protocolo|seguimiento informe|resultado evaluacion informe)$/i',
        '/^investigacion ver (convocatoria|documento)$/i',
    ];

    public function handle(Request $request, Closure $next, string $permisos)
    {
        foreach (explode('|', $permisos) as $permiso) {
            if (self::permite(trim($permiso))) {
                return $next($request);
            }
        }

        abort(403, 'No tienes permiso para esta sección.');
    }

    public static function permite(string $permiso): bool
    {
        if (session('jefe_division') || session('desa')) {
            return true;
        }
        if (! (session('profesor_conact') || session('profesor_sinact'))) {
            return false;
        }
        $permiso = preg_replace('/\s+/', ' ', trim($permiso));
        foreach (self::DOCENTE as $patron) {
            if (preg_match($patron, $permiso)) {
                return true;
            }
        }

        return false;
    }
}
