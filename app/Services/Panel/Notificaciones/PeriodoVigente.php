<?php

namespace App\Services\Panel\Notificaciones;

use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

final readonly class PeriodoVigente
{
    public function __construct(
        public int $id,
        public string $nombre,
        public string $termino,
    ) {}

    public static function resolver(int $seleccionado, string $hoy): ?self
    {
        $periodos = DB::table('gnral_periodos')->where('fecha_inicio', '<=', $hoy)
            ->where('fecha_termino', '>=', $hoy)->limit(2)
            ->get(['id_periodo', 'periodo', 'fecha_inicio', 'fecha_termino']);
        $fila = $periodos->first();
        if ($periodos->count() !== 1 || (int) $fila->id_periodo !== $seleccionado
            || ! self::fechaValida($fila->fecha_inicio) || ! self::fechaValida($fila->fecha_termino)
            || trim((string) $fila->periodo) === '') {
            return null;
        }

        return new self($seleccionado, trim($fila->periodo), $fila->fecha_termino);
    }

    private static function fechaValida(?string $valor): bool
    {
        if ($valor === null || preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $valor) !== 1 || str_starts_with($valor, '0000')) {
            return false;
        }

        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);

        return $fecha !== false && $fecha->format('Y-m-d') === $valor;
    }
}
