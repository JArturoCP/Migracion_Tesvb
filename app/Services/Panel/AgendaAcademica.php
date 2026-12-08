<?php

namespace App\Services\Panel;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

final class AgendaAcademica
{
    private const DIAS = ['LUNES', 'MARTES', 'MIÉRCOLES', 'JUEVES', 'VIERNES', 'SÁBADO', 'DOMINGO'];

    private const DIAS_BUSQUEDA = 35;

    public function paraHorario(?array $horario, ?CarbonInterface $reloj = null): array
    {
        $ahora = CarbonImmutable::instance($reloj ?? now())->setTimezone('America/Mexico_City');
        $hoy = $ahora->startOfDay();
        $hora = $ahora->hour * 60 + $ahora->minute;
        $agenda = [
            'periodo' => $horario['periodo'] ?? null,
            'estado' => $horario['estado'] ?? 'consulta',
            'fecha' => null,
            'bloques' => [],
            'finalizadas' => [],
            'horario_en_excepcion' => [],
            'excepcion' => null,
            'actualizar_en' => $ahora->secondsUntilEndOfDay() + 1,
            'incompleto' => false,
        ];
        if ($agenda['estado'] !== 'disponible') {
            return $agenda;
        }

        $inicio = self::fecha($horario['inicio'] ?? null);
        $termino = self::fecha($horario['termino'] ?? null);
        if ($inicio === null || $termino === null || $hoy->toDateString() < $inicio || $hoy->toDateString() > $termino) {
            return array_replace($agenda, ['estado' => 'periodo']);
        }

        $semana = $this->agrupar($horario['clases']);
        if ($semana === []) {
            return array_replace($agenda, ['estado' => $horario['clases'] === [] ? 'sin_clases' : 'incompleto']);
        }
        $agenda['incompleto'] = collect($horario['clases'])->contains(fn ($clase) => ! in_array($clase['dia'], self::DIAS, true));

        $limite = min($hoy->addDays(self::DIAS_BUSQUEDA)->toDateString(), $termino);
        [$inhabiles, $vacaciones] = $this->calendario((int) $horario['id_periodo'], $inicio, $termino, $hoy->toDateString(), $limite);

        for ($dia = $hoy; $dia->toDateString() <= $limite; $dia = $dia->addDay()) {
            $fecha = $dia->toDateString();
            $excepcion = $this->excepcion($fecha, $inhabiles, $vacaciones);
            if ($excepcion !== null) {
                if ($dia->eq($hoy)) {
                    $agenda['excepcion'] = $excepcion;
                    $agenda['horario_en_excepcion'] = array_map(
                        fn ($bloque) => $bloque + ['estado' => 'Horario semanal en fecha marcada por planeación'],
                        $semana[$dia->isoWeekday() - 1] ?? []
                    );
                }

                continue;
            }

            $bloques = $semana[$dia->isoWeekday() - 1] ?? [];
            if ($dia->eq($hoy)) {
                [$actuales, $finalizadas] = $this->clasificar($bloques, $hora);
                $agenda['finalizadas'] = $finalizadas;
                $bloques = $actuales;
                foreach ($actuales as $bloque) {
                    foreach ([$bloque['inicio'], $bloque['fin']] as $minuto) {
                        if ($minuto !== null && $minuto > $hora) {
                            $agenda['actualizar_en'] = min($agenda['actualizar_en'], ($minuto - $hora) * 60 - $ahora->second);
                        }
                    }
                }
            }
            if ($bloques === []) {
                continue;
            }

            return array_replace($agenda, ['estado' => $dia->eq($hoy) ? 'hoy' : 'siguiente', 'fecha' => $fecha, 'bloques' => $bloques]);
        }

        return array_replace($agenda, ['estado' => 'sin_siguiente']);
    }

    /** Solo registros fechados y acotados al periodo. Su existencia no certifica la cobertura del calendario. */
    private function calendario(int $idPeriodo, string $inicio, string $termino, string $hoy, string $limite): array
    {
        $inhabiles = [];
        $vacaciones = [];
        try {
            $registros = DB::table('plan_dias_no_laborales')->where('id_periodo', $idPeriodo)
                ->whereBetween('fecha', [$hoy, $limite])->distinct()->pluck('fecha');
            foreach ($registros as $registro) {
                $fecha = self::fecha($registro);
                if ($fecha !== null && $fecha >= $inicio && $fecha <= $termino) {
                    $inhabiles[$fecha] = true;
                }
            }
        } catch (QueryException) {
            // En instalaciones sin esta fuente se conserva el horario semanal programado.
        }
        try {
            $intervalos = DB::table('plan_dias_vacaciones')->where('id_periodo', $idPeriodo)
                ->where('f_inicio', '<=', $limite)->where('f_final', '>=', $hoy)->distinct()->get(['f_inicio', 'f_final']);
            foreach ($intervalos as $intervalo) {
                $desde = self::fecha($intervalo->f_inicio);
                $hasta = self::fecha($intervalo->f_final);
                if ($desde !== null && $hasta !== null && $desde <= $hasta && $desde >= $inicio && $hasta <= $termino) {
                    $vacaciones[] = [$desde, $hasta];
                }
            }
        } catch (QueryException) {
            // Cada fuente puede estar disponible de forma independiente.
        }

        return [$inhabiles, $vacaciones];
    }

    private static function fecha(mixed $valor): ?string
    {
        if (! is_string($valor) || ! preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $valor, $partes)) {
            return null;
        }

        return checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1]) ? $valor : null;
    }

    private function excepcion(string $fecha, array $inhabiles, array $vacaciones): ?string
    {
        foreach ($vacaciones as [$desde, $hasta]) {
            if ($fecha >= $desde && $fecha <= $hasta) {
                return 'Vacaciones registradas en el calendario de planeación.';
            }
        }

        return isset($inhabiles[$fecha]) ? 'Día no laboral registrado en el calendario de planeación.' : null;
    }

    private function agrupar(array $clases): array
    {
        $series = [];
        foreach ($clases as $clase) {
            $dia = array_search($clase['dia'], self::DIAS, true);
            if ($dia === false) {
                continue;
            }
            [$inicio, $fin] = self::intervalo($clase['hora']);
            // Los IDs de la asignación oficial distinguen recursamientos, docentes y perfiles.
            $puedeAgrupar = isset($clase['id_asignacion'], $clase['id_grupo'], $clase['id_materia'], $clase['id_docente'], $clase['id_aula']);
            $clave = serialize([$clase['id_asignacion'] ?? null, $clase['id_grupo'] ?? null,
                $clase['id_materia'] ?? null, $clase['id_docente'] ?? null, $clase['id_aula'] ?? null, $clase['aprobado'] ?? null]);
            $series[$dia][$clave][] = [
                'materia' => $clase['materia'],
                'aula' => $clase['aula'],
                'aprobado' => $clase['aprobado'] ?? null,
                'inicio' => $inicio,
                'fin' => $fin,
                'agrupar' => $puedeAgrupar,
            ];
        }

        $semana = [];
        foreach ($series as $dia => $grupos) {
            $semana[$dia] = [];
            foreach ($grupos as $bloques) {
                usort($bloques, fn ($a, $b) => self::compararBloques($a, $b));
                $unidos = [];
                $intervalosVistos = [];
                foreach ($bloques as $bloque) {
                    if ($bloque['agrupar'] && $bloque['fin'] !== null) {
                        $intervalo = $bloque['inicio'].':'.$bloque['fin'];
                        if (isset($intervalosVistos[$intervalo])) {
                            continue;
                        }
                        $intervalosVistos[$intervalo] = true;
                    }
                    $ultimo = array_key_last($unidos);
                    if ($ultimo !== null && $bloque['agrupar'] && $bloque['fin'] !== null
                        && $unidos[$ultimo]['fin'] === $bloque['inicio']) {
                        $unidos[$ultimo]['fin'] = $bloque['fin'];
                    } else {
                        $unidos[] = $bloque;
                    }
                }
                array_push($semana[$dia], ...$unidos);
            }
            usort($semana[$dia], fn ($a, $b) => self::compararBloques($a, $b));
        }

        return $semana;
    }

    private static function compararBloques(array $a, array $b): int
    {
        return [$a['inicio'] ?? PHP_INT_MAX, $a['fin'] ?? PHP_INT_MAX, $a['materia']]
            <=> [$b['inicio'] ?? PHP_INT_MAX, $b['fin'] ?? PHP_INT_MAX, $b['materia']];
    }

    private static function intervalo(string $hora): array
    {
        if (! preg_match('/\A(\d{1,2}:\d{2})(?:\s*[-–]\s*(\d{1,2}:\d{2}))?\z/u', trim($hora), $partes)) {
            return [null, null];
        }
        $inicio = self::minutos($partes[1]);
        $fin = isset($partes[2]) ? self::minutos($partes[2], true) : null;

        return [$inicio, $inicio !== null && $fin !== null && $fin > $inicio ? $fin : null];
    }

    private static function minutos(string $tiempo, bool $fin = false): ?int
    {
        [$horas, $minutos] = array_map('intval', explode(':', $tiempo));
        if ($fin && $horas === 24 && $minutos === 0) {
            return 1440;
        }

        return $horas < 24 && $minutos < 60 ? $horas * 60 + $minutos : null;
    }

    private function clasificar(array $bloques, int $hora): array
    {
        $actuales = [];
        $finalizadas = [];
        foreach ($bloques as $bloque) {
            $inicio = $bloque['inicio'];
            $fin = $bloque['fin'];
            if ($fin !== null && $fin <= $hora) {
                $finalizadas[] = $bloque + ['estado' => 'Finalizada según horario'];
            } else {
                $actuales[] = $bloque + ['estado' => match (true) {
                    $inicio === null => 'Horario por confirmar',
                    $fin === null => 'Hora de término sin confirmar',
                    $inicio <= $hora => 'En curso según horario',
                    default => 'Programada',
                }];
            }
        }

        // Los bloques con hora incompleta quedan consultables después de los actuales y siguientes.
        usort($actuales, fn ($a, $b) => ($a['fin'] === null) <=> ($b['fin'] === null));
        foreach ($actuales as &$bloque) {
            if ($bloque['estado'] === 'Programada') {
                $bloque['estado'] = 'Próxima clase';
                break;
            }
        }

        return [$actuales, $finalizadas];
    }
}
