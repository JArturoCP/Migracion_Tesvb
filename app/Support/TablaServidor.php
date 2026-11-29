<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Respuesta para DataTables en modo servidor (serverSide: true): la búsqueda, el orden y la página se
 * resuelven en SQL y solo viaja al navegador la página visible, en vez de imprimir toda la tabla en el HTML.
 *
 *   if (TablaServidor::esPeticion($request)) {
 *       return TablaServidor::responder($request, $consulta, ['email' => 'users.email', 'estado' => 'users.info_ok']);
 *   }
 *
 * $columnas: nombre de la columna en DataTables (columns[i][data]) => columna SQL. Solo esas columnas se
 * pueden buscar u ordenar (lista blanca); los valores del usuario van siempre como parámetros.
 */
class TablaServidor
{
    /** Máximo de filas por página (también para "Todos"). */
    public const MAXIMO = 500;

    public static function esPeticion(Request $request): bool
    {
        return $request->has('draw') && $request->has('columns');
    }

    public static function responder(Request $request, Builder $consulta, array $columnas, ?callable $fila = null): JsonResponse
    {
        $total = (clone $consulta)->count();

        $buscar = trim((string) data_get($request->input('search'), 'value', ''));
        $buscables = [];
        $pedidas = (array) $request->input('columns', []);
        foreach ($pedidas as $c) {
            $nombre = is_array($c) ? ($c['data'] ?? null) : null;
            if (is_string($nombre) && isset($columnas[$nombre]) && filter_var($c['searchable'] ?? 'true', FILTER_VALIDATE_BOOLEAN)) {
                $buscables[] = $columnas[$nombre];
            }
        }
        if ($buscar !== '' && $buscables) {
            $patron = '%' . addcslashes($buscar, '%_\\') . '%';
            $consulta->where(function ($q) use ($buscables, $patron) {
                foreach ($buscables as $col) {
                    $q->orWhere($col, 'like', $patron);
                }
            });
        }
        $filtrados = $buscar !== '' ? (clone $consulta)->count() : $total;

        foreach ((array) $request->input('order', []) as $o) {
            $nombre = data_get($pedidas, ((int) ($o['column'] ?? -1)) . '.data');
            if (is_string($nombre) && isset($columnas[$nombre])) {
                $consulta->orderBy($columnas[$nombre], strtolower($o['dir'] ?? '') === 'desc' ? 'desc' : 'asc');
            }
        }

        $inicio = max(0, (int) $request->input('start', 0));
        $largo = (int) $request->input('length', 10);
        $largo = ($largo < 1 || $largo > self::MAXIMO) ? self::MAXIMO : $largo;
        $filas = $consulta->offset($inicio)->limit($largo)->get();

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtrados,
            'data' => $fila ? $filas->map($fila)->values() : $filas,
        ]);
    }
}
