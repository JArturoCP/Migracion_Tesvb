<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protege las rutas GET que además de mostrar una pantalla (o redirigir a ella) modifican datos.
 * Las acciones puras (aceptar, eliminar, enviar…) ya son POST: routes/web.php y resources/js/rutas_post.js.
 *
 * Una petición GET a estas rutas solo se atiende si viene del propio sistema: se rechaza (403) cuando
 * - viene de otro sitio (Sec-Fetch-Site: cross-site, o Referer de otro dominio),
 * - es una precarga del navegador (Sec-Purpose / Purpose: prefetch), o
 * - es HEAD (Laravel ejecuta el controlador completo también en HEAD).
 * Así un enlace o imagen en otra página, un correo o un verificador de enlaces no pueden disparar la acción.
 */
class ProtegerGetQueEscribe
{
    /** URIs (como en routes/web.php) cuyo GET escribe en la base de datos. */
    public const RUTAS = [
        'Migrar',
        'auditorias/acciones/{accione}',
        'auditorias/conformidadesyacciones/{conformidadesyaccione}',
        'auditorias/hoja_trabajo/{hoja_trabajo}',
        'auditorias/informe/{informe}',
        'auditorias/notas_auditorias/{notas_auditoria}',
        'auditorias/responsables/{responsable}',
        'crear_pdf/{prof}/{init_periodo}/{tiempo}/{fin_periodo}',
        'datos_alumno',
        'desactivar',
        'desactivar/create',
        'desactivar/{desactivar}',
        'desactivar/{desactivar}/edit',
        'desarrollo-academico/areas-atencion',
        'distribucion/{carrera}',
        'egel/seccion/{id_seccion}/pregunta',
        'examen_general/seccion/{id_seccion}/pregunta',
        'formatos/distribucion/{distribucion}',
        'formatos/horas_docentes',
        'formatos/relacion/{relacion}',
        'generales/jefaturas',
        'p_educativa/datos/{carrera}/{cargo}',
        'plantilla/horario/{id}',
        'relacion/ver/{ver}',
        'residencia/revisar_anteproyecto/{id_anteproyecto}/{id_profesor}',
        'residencia/seguimiento_alumno/{id_anteproyecto}',
        'residencia/seguimiento_residencia',
        'riesgos/seguimiento/tabla',
        'tutorias/evaluacion_tutor/estado',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $ruta = $request->route();

        if ($ruta && in_array($ruta->uri(), self::RUTAS, true) && $this->rechazar($request)) {
            abort(403, 'Esta acción solo puede ejecutarse desde el propio sistema.');
        }

        return $next($request);
    }

    private function rechazar(Request $request): bool
    {
        if ($request->isMethod('HEAD')) {
            return true;
        }

        $proposito = strtolower($request->headers->get('Sec-Purpose', '') . ' ' . $request->headers->get('Purpose', '') . ' ' . $request->headers->get('X-Moz', ''));
        if (str_contains($proposito, 'prefetch') || str_contains($proposito, 'prerender')) {
            return true;
        }

        $sitio = $request->headers->get('Sec-Fetch-Site');
        if ($sitio !== null) {
            return $sitio === 'cross-site';
        }

        // Navegadores sin Sec-Fetch-*: si hay Referer, debe ser del mismo host.
        $referer = $request->headers->get('referer');
        if ($referer) {
            $host = parse_url($referer, PHP_URL_HOST);

            return $host !== null && strcasecmp($host, $request->getHost()) !== 0;
        }

        return false;
    }
}
