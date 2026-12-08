@php
    $horaVisible = fn (int $minutos) => sprintf('%02d:%02d', intdiv($minutos, 60), $minutos % 60);
    $inicio = $bloque['inicio'];
    $fin = $bloque['fin'];
    $duracion = $fin !== null ? $fin - $inicio : null;
    $estado = $bloque['estado'] ?? ($fin === null ? 'Horario por confirmar' : 'Programada');
@endphp
<li class="td-agenda-block" @if($estado === 'En curso según horario') data-en-curso @endif>
    <div class="td-agenda-time">
        @if($inicio !== null)
            <strong>{{ $horaVisible($inicio) }}{{ $fin !== null ? '–'.$horaVisible($fin) : '' }}</strong>
            @if($duracion !== null)
                <span class="td-muted">{{ $duracion >= 60 ? intdiv($duracion, 60).' h' : '' }}{{ $duracion % 60 ? ' '.($duracion % 60).' min' : '' }}</span>
            @endif
        @else
            <span class="td-muted">Horas sin confirmar</span>
        @endif
    </div>
    <div>
        <p class="td-agenda-subject">{{ $bloque['materia'] }}</p>
        @if(filled($bloque['aula']))
            <span class="td-muted">{{ $bloque['aula'] }}</span>
        @endif
        @if($estado !== 'Programada')
            <span class="td-agenda-status">{{ $estado }}</span>
        @endif
        @if(($bloque['aprobado'] ?? null) === false)
            <span class="td-muted">Horario pendiente de aprobación</span>
        @endif
    </div>
</li>
