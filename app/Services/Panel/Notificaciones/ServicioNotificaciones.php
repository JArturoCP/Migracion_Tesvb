<?php

namespace App\Services\Panel\Notificaciones;

use App\Http\Middleware\SoloAlumnos;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Log;
use Throwable;
use UnexpectedValueException;

final class ServicioNotificaciones
{
    /** @param iterable<ProveedorNotificaciones> $proveedores */
    public function __construct(
        private readonly iterable $proveedores,
        private readonly Router $rutas,
    ) {}

    public function consultar(string $usuario, int $alumno, string $cuenta, int $seleccionado): array
    {
        $ambito = self::ambitoDeCuenta($usuario);
        $proveedores = [];
        if (app()->environment(['local', 'testing'])) {
            foreach ($this->proveedores as $proveedor) {
                if (config('notificaciones_estudiantiles.proveedores.'.$proveedor->clave()) === true) {
                    $proveedores[] = $proveedor;
                }
            }
        }

        $hoy = now('America/Mexico_City')->toDateString();
        $parcial = false;
        $periodo = null;
        foreach ($proveedores as $proveedor) {
            if ($proveedor->requierePeriodoVigente()) {
                try {
                    $periodo = PeriodoVigente::resolver($seleccionado, $hoy);
                } catch (Throwable $error) {
                    $parcial = true;
                    $this->registrarError('periodo', $error);
                }
                break;
            }
        }

        $contexto = new ContextoEstudiantil($alumno, $cuenta, $hoy, $periodo);
        $avisos = [];
        foreach ($proveedores as $proveedor) {
            if ($proveedor->requierePeriodoVigente() && $periodo === null) {
                continue;
            }

            try {
                $lote = [];
                foreach ($proveedor->consultar($contexto) as $aviso) {
                    $id = self::firmar(['aviso', $ambito, $proveedor->clave(), $aviso->clave]);
                    $lote[$id] ??= [
                        'id' => $id,
                        'version' => self::firmar(['version', $id, $aviso->revision]),
                        'categoria' => $proveedor->clave(),
                        'tipo' => $aviso->tipo->value,
                        'titulo' => $aviso->titulo,
                        'mensaje' => $aviso->mensaje,
                        'icono' => $aviso->icono,
                        'prioridad' => $aviso->prioridad,
                        'fecha' => $aviso->fecha,
                        'semantica_fecha' => $aviso->semanticaFecha,
                        'periodo' => $aviso->periodo,
                        'destino' => $this->destino($aviso->destino),
                        'vigencia' => ['criterio' => $aviso->vigencia, 'hasta' => $aviso->vigenteHasta],
                        'accionable' => $aviso->accionable,
                    ];
                }
                $avisos += $lote;
            } catch (Throwable $error) {
                $parcial = true;
                $this->registrarError($proveedor->clave(), $error);
            }
        }

        $avisos = array_values($avisos);
        usort($avisos, static fn (array $a, array $b): int => ($b['prioridad'] <=> $a['prioridad'])
            ?: strcmp($b['fecha'] ?? '', $a['fecha'] ?? '') ?: strcmp($a['id'], $b['id']));

        return [
            'ambito' => $ambito,
            'estado' => $parcial ? 'parcial' : 'disponible',
            'total_vigentes' => count($avisos),
            'avisos' => $avisos,
        ];
    }

    private function destino(?DestinoAviso $destino): ?string
    {
        if ($destino === null) {
            return null;
        }

        $ruta = $this->rutas->getRoutes()->getByName($destino->value);
        $middleware = $ruta?->gatherMiddleware() ?? [];
        if ($ruta === null || ! in_array('GET', $ruta->methods(), true) || $ruta->parameterNames() !== []
            || ! in_array('auth', $middleware, true) || ! in_array(SoloAlumnos::class, $middleware, true)) {
            throw new UnexpectedValueException('El destino de notificaciones no cumple el contrato.');
        }

        return route($destino->value, [], false);
    }

    public static function ambitoDeCuenta(string $usuario): string
    {
        return self::firmar(['cuenta', $usuario]);
    }

    private static function firmar(array $partes): string
    {
        $clave = config('app.key');
        if (! is_string($clave) || $clave === '') {
            throw new UnexpectedValueException('Falta la clave de aplicación para firmar avisos.');
        }

        return hash_hmac('sha256', json_encode(['notificaciones-estudiantiles', ...$partes], JSON_THROW_ON_ERROR), $clave);
    }

    private function registrarError(string $fuente, Throwable $error): void
    {
        Log::warning('No se pudo consultar una fuente de notificaciones estudiantiles.', [
            'fuente' => $fuente,
            'tipo' => $error::class,
        ]);
    }
}
