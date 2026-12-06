@php
    $fechaAgenda = $agenda['fecha'] ? \Carbon\CarbonImmutable::parse($agenda['fecha'], 'America/Mexico_City')->locale('es')->isoFormat('dddd D [de] MMMM') : null;
    $relevantes = array_slice($agenda['bloques'], 0, 4);
    $restantes = array_slice($agenda['bloques'], 4);
    $mensaje = match ($agenda['estado']) {
        'consulta' => 'No se pudo consultar tu horario.',
        'periodo' => 'No hay un periodo vigente con fechas verificables para consultar el horario.',
        'sin_clases' => 'No hay clases programadas en tu horario del periodo vigente.',
        'incompleto' => 'El horario tiene registros sin un día verificable.',
        'sin_siguiente' => 'No se encontró otra jornada programada en el periodo y rango consultados.',
        default => null,
    };
@endphp
<section class="td-card td-agenda" aria-labelledby="estudiante-agenda" data-panel-bloque="agenda" data-actualizar-en="{{ (int) ceil($agenda['actualizar_en']) }}">
    <header class="td-agenda-header">
        <div>
            <h3 id="estudiante-agenda" tabindex="-1">Mi agenda académica</h3>
            @if($agenda['periodo'])
                <p class="td-muted">Horario vigente · {{ $agenda['periodo'] }}</p>
            @endif
        </div>
        @if($urlHorario)
            <a href="{{ $urlHorario }}" class="td-link">Ver horario completo</a>
        @endif
    </header>

    @if($agenda['excepcion'])
        <p class="td-card-state">{{ $agenda['excepcion'] }}</p>
    @elseif(in_array($agenda['estado'], ['siguiente', 'sin_siguiente'], true) && $agenda['finalizadas'])
        <p class="td-card-state">La jornada de hoy terminó según el horario.</p>
    @endif
    @if($mensaje)
        <p class="td-card-state">{{ $mensaje }}</p>
    @endif
    @if($agenda['incompleto'])
        <p class="td-card-state">Hay registros sin un día verificable. Consulta el horario completo.</p>
    @endif
    @if($fechaAgenda)
        <h4 class="td-agenda-date">{{ $agenda['estado'] === 'hoy' ? 'Hoy' : 'Siguiente jornada programada' }} · <time datetime="{{ $agenda['fecha'] }}">{{ $fechaAgenda }}</time></h4>
        <ol class="td-agenda-list" role="list">
            @foreach($relevantes as $bloque)
                @include('panel.dashboard.estudiante.bloque-agenda')
            @endforeach
        </ol>
    @endif
    @if($restantes || $agenda['finalizadas'])
        <details class="td-agenda-more" data-agenda-detalle="bloques">
            <summary>{{ $restantes ? 'Ver más bloques ('.count($restantes).')' : 'Ver clases finalizadas de hoy ('.count($agenda['finalizadas']).')' }}</summary>
            @if($restantes)
                <ol class="td-agenda-list" role="list">
                    @foreach($restantes as $bloque)
                        @include('panel.dashboard.estudiante.bloque-agenda')
                    @endforeach
                </ol>
            @endif
            @if($agenda['finalizadas'])
                <h4 class="td-agenda-date">Clases finalizadas de hoy</h4>
                <ol class="td-agenda-list" role="list">
                    @foreach($agenda['finalizadas'] as $bloque)
                        @include('panel.dashboard.estudiante.bloque-agenda')
                    @endforeach
                </ol>
            @endif
        </details>
    @endif
    @if($agenda['horario_en_excepcion'])
        <details class="td-agenda-more" data-agenda-detalle="excepcion">
            <summary>Consultar el horario semanal de hoy</summary>
            <ol class="td-agenda-list" role="list">
                @foreach($agenda['horario_en_excepcion'] as $bloque)
                    @include('panel.dashboard.estudiante.bloque-agenda')
                @endforeach
            </ol>
        </details>
    @endif
    @if($fechaAgenda || $agenda['excepcion'])
        <p class="td-agenda-note td-muted">Horario programado. Consulta los avisos oficiales para confirmar cambios o suspensiones.</p>
    @endif
</section>

@if(empty($vistaPreviaDashboard))
    @push('scripts')
        @include('panel.dashboard.estudiante.actualizacion-agenda')
    @endpush
@endif
