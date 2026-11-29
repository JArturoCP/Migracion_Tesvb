<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Exige que los identificadores (`id` e `id_*`) sean números enteros.
 *
 * - Parámetros de ruta ({id}, {id_alumno}, …): si no son enteros, 404.
 * - Datos enviados (query, formulario o JSON, en el primer nivel o en listas id_x[]; lo anidado más hondo
 *   y los archivos no se revisan): si no son enteros, error de validación (redirige con el error o
 *   responde 422 en peticiones AJAX/JSON).
 *
 * Se aceptan valores vacíos ('' / null / 'null' / 'undefined') para no cambiar el comportamiento de las
 * pantallas que envían el campo sin elegir. Las rutas y campos de RUTAS_LIBRES y CAMPOS_LIBRES llevan
 * texto a propósito (listas separadas por comas, nombres de archivo o valores como "Nueva").
 */
class ValidarIdsEnteros
{
    /** Rutas cuyos parámetros id_* no son enteros (listas "id,id,nombre…" o nombres de archivo). */
    private const RUTAS_LIBRES = [
        'archivo_alumno/{id_file}',
        'archivo_docente/{id_file}',
        'promedio/{id_profesor}',
        'promedio_carrera/{id_profesor}',
        'reportes/{id_profesor}',
        'reportes2/{id_profesor}/{condi}/{carre}',
        'reporte_comentario_docente/{id_docente}',
        'ver_comentario_docente/{id_docente}/{id_grupo}/{grupo}/{id_materia}',
    ];

    /** Campos id_* que no son identificadores numéricos. */
    private const CAMPOS_LIBRES = ['id_nota', 'id_seguro_social'];

    private const VACIOS = ['', 'null', 'undefined'];

    public function handle(Request $request, Closure $next): Response
    {
        $ruta = $request->route();

        if ($ruta && !in_array($ruta->uri(), self::RUTAS_LIBRES, true)) {
            foreach ($ruta->parameters() as $nombre => $valor) {
                if ($this->esId($nombre) && is_scalar($valor) && !$this->esEntero($valor)) {
                    abort(404);
                }
            }
        }

        $errores = [];
        foreach ($request->all() as $nombre => $valor) {
            if (!is_string($nombre) || !$this->esId($nombre) || in_array($nombre, self::CAMPOS_LIBRES, true)) {
                continue;
            }
            $valores = is_array($valor) ? $valor : [$valor];
            foreach ($valores as $v) {
                if (!is_array($v) && !$this->esEntero($v)) {
                    $errores[$nombre] = 'El campo ' . $nombre . ' debe ser un número entero.';
                    break;
                }
            }
        }

        if ($errores) {
            throw ValidationException::withMessages($errores);
        }

        return $next($request);
    }

    private function esId(string $nombre): bool
    {
        return $nombre === 'id' || str_starts_with($nombre, 'id_');
    }

    private function esEntero(mixed $valor): bool
    {
        if ($valor === null || is_int($valor) || is_bool($valor)) {
            return true;
        }
        if (is_float($valor)) {
            return floor($valor) === $valor;
        }
        if (!is_string($valor)) {
            return !is_scalar($valor); // archivos subidos u otros objetos: no son identificadores
        }
        $valor = trim($valor);

        return in_array(strtolower($valor), self::VACIOS, true) || preg_match('/^-?\d{1,18}$/', $valor) === 1;
    }
}
