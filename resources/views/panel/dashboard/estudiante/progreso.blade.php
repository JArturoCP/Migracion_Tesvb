@php
    $trayectoria = $progreso ?? [];
    $promedio = $trayectoria['promedio'] ?? null;
    $complementarios = $trayectoria['complementarios'] ?? [];
    $avance = $trayectoria['porcentaje'] ?? null;
    $motivoHistorial = $trayectoria['motivo_historial'] ?? null;
    $motivoPlan = $trayectoria['motivo_plan'] ?? null;
    $sinPeriodosPrevios = $trayectoria['sin_periodos_previos'] ?? ($motivoHistorial === 'sin_historial_previo');
    $vistaSinDatos = !empty($vistaPreviaDashboard) && !isset($trayectoria['estado']);
    $consultaFallida = $motivoHistorial === 'consulta' && $motivoPlan === 'consulta'
        && ($complementarios['motivo'] ?? null) === 'consulta';

    $mensajeHistorial = match ($motivoHistorial) {
        'sin_resultados' => 'El historial no tiene calificaciones finales disponibles para el corte.',
        'sin_corte' => 'El periodo de corte académico todavía no está confirmado.',
        'historial_anterior' => 'Hay registros anteriores al periodo 20 que requieren conciliación.',
        'intentos_duplicados' => 'Hay más de un intento registrado para una materia en el mismo periodo.',
        'evaluaciones_inconsistentes' => 'El historial contiene evaluaciones incompletas o inconsistentes.',
        'periodo_inconsistente' => 'Hay periodos del historial pendientes de conciliar.',
        'requisito_inconsistente', 'requisito_sin_acta' => 'Hay registros de acreditación académica que requieren conciliación.',
        'materia_inconsistente', 'corte_fuera_del_historial'
            => 'Una parte del historial requiere conciliación con Servicios Escolares.',
        default => $trayectoria['estado'] ?? 'Por verificar',
    };

    $detallePlan = match ($motivoPlan) {
        'sin_reticula' => 'Falta identificar la retícula de tu plan.',
        'reticulas_multiples', 'reticula_no_conciliada' => 'La retícula del plan requiere conciliación.',
        'requisito_sin_confirmar' => 'Faltan los créditos requeridos de tu plan.',
        'consulta' => 'No se pudo consultar la retícula.',
        'sin_corte' => 'Falta confirmar el corte académico.',
        default => null,
    };
    $mensajeComplementarias = match ($complementarios['motivo'] ?? null) {
        'registro_inconsistente' => 'La acreditación complementaria requiere validación.',
        'consulta' => 'No se pudo consultar la acreditación complementaria.',
        default => $complementarios['estado'] ?? null,
    };
    $rubros = [
        ['id' => 'total', 'titulo' => 'Créditos totales', 'acreditados' => $trayectoria['total'] ?? null, 'requeridos' => $trayectoria['requisito_total'] ?? null],
        ['id' => 'academicos', 'titulo' => 'Créditos académicos', 'acreditados' => $trayectoria['academicos'] ?? null, 'requeridos' => $trayectoria['requisito_academico'] ?? null],
        ['id' => 'complementarios', 'titulo' => 'Créditos complementarios', 'acreditados' => $complementarios['acreditados'] ?? null, 'requeridos' => $trayectoria['requisito_complementario'] ?? null],
    ];
    $urlComplementarias = session()->has('palumno') ? null : (collect($accesosAlumno)->firstWhere('titulo', 'Complementarias')['url'] ?? null);
@endphp

<section class="td-card td-trajectory" aria-labelledby="estudiante-trayectoria">
    <h3 id="estudiante-trayectoria">Mi trayectoria académica</h3>

    @if($vistaSinDatos || $consultaFallida)
        <p class="td-card-state">{{ $vistaSinDatos ? 'Esta vista previa no incluye datos de trayectoria académica.' : 'No se pudo consultar tu trayectoria académica.' }}</p>
    @else
        <section aria-labelledby="estudiante-promedio-acumulado">
            <h4 id="estudiante-promedio-acumulado">Promedio general acumulado</h4>
            @if($promedio !== null)
                <p><strong class="td-trajectory-value">{{ $promedio }}</strong> <span class="td-muted">de 100</span></p>
            @elseif($sinPeriodosPrevios)
                <p class="td-muted">Aún no hay periodos anteriores en tu historial. El promedio acumulado estará disponible cuando corresponda al corte académico institucional.</p>
            @else
                <p class="td-muted">{{ $mensajeHistorial }}</p>
            @endif
        </section>

        <section aria-labelledby="estudiante-progreso">
            <h4 id="estudiante-progreso">Mi progreso académico</h4>
            @if($avance !== null)
                <p><strong class="td-trajectory-value">{{ number_format($avance, 2, '.', '') }} %</strong> de avance en créditos</p>
                <p class="td-muted">{{ $trayectoria['restantes'] }} créditos restantes</p>
            @endif

            @foreach($rubros as $rubro)
                @php
                    $acreditados = $rubro['acreditados'];
                    $requeridos = $rubro['requeridos'];
                    $barra = $acreditados !== null && $requeridos > 0 && $acreditados <= $requeridos
                        && ($rubro['id'] !== 'total' || $avance !== null);
                    $segmentos = $rubro['id'] === 'complementarios' && $requeridos === 5;
                @endphp
                @if($acreditados !== null || $requeridos !== null)
                    <div class="td-credit-entry" @if($rubro['id'] === 'complementarios') data-panel-metrica="complementarias" @endif>
                        <p id="estudiante-creditos-{{ $rubro['id'] }}"><strong>{{ $rubro['titulo'] }}</strong></p>
                        <p class="td-muted">
                            @if($acreditados !== null && $requeridos !== null)
                                {{ $acreditados }} de {{ $requeridos }} acreditados
                            @elseif($acreditados !== null)
                                {{ $acreditados }} acreditados
                            @else
                                {{ $requeridos }} requeridos
                            @endif
                        </p>
                        @if($barra && $segmentos)
                            <div class="td-credit-segments" aria-hidden="true">
                                @for($i = 1; $i <= $requeridos; $i++)
                                    <span @class(['td-credit-earned' => $i <= $acreditados])></span>
                                @endfor
                            </div>
                        @elseif($barra)
                            <progress aria-labelledby="estudiante-creditos-{{ $rubro['id'] }}" value="{{ $acreditados }}" max="{{ $requeridos }}"></progress>
                        @endif
                    </div>
                @endif
            @endforeach

            @if(($trayectoria['academicos'] ?? null) === null)
                <p class="td-card-state">{{ $sinPeriodosPrevios ? $mensajeHistorial : 'Los créditos académicos y totales dependen de la verificación del historial.' }}</p>
            @endif
            @if(!empty($complementarios['motivo']) || (($complementarios['acreditados'] ?? null) === null && isset($complementarios['estado'])))
                <p class="td-card-state">{{ $mensajeComplementarias }}</p>
            @endif
            @if(($trayectoria['requisito_total'] ?? null) === null)
                <p class="td-card-state">{{ $detallePlan ?? 'Requisito del plan por verificar.' }}</p>
            @elseif($avance === null && ($trayectoria['total'] ?? null) !== null)
                <p class="td-card-state">Los créditos acreditados requieren conciliación con los requisitos del plan.</p>
            @endif
        </section>
    @endif

    @if($urlComplementarias)
        <a class="td-link" href="{{ $urlComplementarias }}">Abrir Complementarias</a>
    @endif
    <p class="td-muted td-progress-note">Información de carácter informativo. No sustituye el historial académico oficial expedido por Servicios Escolares.</p>
</section>
