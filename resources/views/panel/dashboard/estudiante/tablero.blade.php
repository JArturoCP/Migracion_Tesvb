@php
    $periodoAcademico = $tablero['periodo'] ?? $estudiante['periodo'] ?? null;
    $academicoDisponible = $tablero['academico_disponible'] ?? false;
    $materias = $tablero['materias'] ?? [];
    $unidades = $tablero['unidades'] ?? null;
    $porVerificar = $tablero['calificaciones_por_verificar'] ?? false;
    $promedio = $tablero['promedio'] ?? null;
    $tutor = $tablero['tutor'] ?? null;
    $urlCalificaciones = collect($accesosAlumno)->firstWhere('titulo', 'Calificaciones')['url'] ?? null;
    $urlTutorias = collect($accesosAlumno)->firstWhere('titulo', 'Tutorías')['url'] ?? null;
    $urlHorario = collect($estudiante['accesos'])->firstWhere('titulo', 'Horario')['url'] ?? null;
@endphp

<div class="td-academic-column">
    <section class="td-card td-academic-summary" aria-labelledby="estudiante-resumen" data-panel-dashboard="alumno">
        <h3 id="estudiante-resumen">Mi resumen académico</h3>
        @if($periodoAcademico)
            <p class="td-muted">Periodo seleccionado · {{ $periodoAcademico }}</p>
        @endif
        @if(!$estudiante['contexto'])
            <p class="td-card-state">Los datos del periodo seleccionado no están disponibles.</p>
        @elseif(!$academicoDisponible)
            <p class="td-card-state">No se pudo consultar el resumen académico.</p>
        @elseif(!$materias)
            <p class="td-card-state">Aún no tienes carga académica validada en este periodo.</p>
        @else
            <dl class="td-summary">
                <div>
                    <dt>{{ $promedio !== null && $unidades['calificadas'] < $unidades['total'] ? 'Promedio parcial del periodo' : 'Promedio del periodo' }}</dt>
                    <dd>{{ $promedio !== null ? number_format($promedio, 1) : ($porVerificar ? 'Por verificar' : 'Sin calificaciones') }}</dd>
                </div>
                <div><dt>Materias inscritas</dt><dd>{{ count($materias) }}</dd></div>
                <div><dt>Créditos inscritos</dt><dd>{{ $tablero['creditos'] }}</dd></div>
            </dl>

            @if($unidades['total'] > 0)
                <div class="td-units">
                    <label for="estudiante-unidades-progreso">Unidades calificadas</label>
                    <span>{{ $unidades['calificadas'] }} de {{ $unidades['total'] }}</span>
                    <progress id="estudiante-unidades-progreso" value="{{ $unidades['calificadas'] }}" max="{{ $unidades['total'] }}"></progress>
                </div>
            @endif

            @if($unidades['reprobadas'] > 0)
                <p class="td-card-state td-warning">{{ $unidades['reprobadas'] === 1 ? 'Tienes 1 unidad reprobada registrada.' : 'Tienes '.$unidades['reprobadas'].' unidades reprobadas registradas.' }}
                    @if($urlCalificaciones)
                        <a class="td-link" href="{{ $urlCalificaciones }}">Ver Calificaciones</a>
                    @endif
                </p>
            @elseif(!$porVerificar && $unidades['calificadas'] > 0)
                <p class="td-card-state">Sin unidades reprobadas registradas.</p>
            @endif

            @if($porVerificar)
                <p class="td-card-state">Hay registros de calificación por verificar. El avance cuenta las unidades con una calificación válida y única.
                    @if($urlCalificaciones && $unidades['reprobadas'] === 0)
                        <a class="td-link" href="{{ $urlCalificaciones }}">Ver Calificaciones</a>
                    @endif
                </p>
            @elseif($unidades['calificadas'] === 0)
                <p class="td-card-state">Sin calificaciones por unidad disponibles.</p>
            @elseif($unidades['calificadas'] < $unidades['total'])
                <p class="td-card-state">Hay calificaciones pendientes.</p>
            @endif
        @endif
    </section>

    @include('panel.dashboard.estudiante.progreso')
</div>

<div class="td-academic-column">
    @include('panel.dashboard.estudiante.agenda')

    <section class="td-card td-tutor" aria-labelledby="estudiante-tutor">
        <h3 id="estudiante-tutor">Mi tutor</h3>
        @if(!($tablero['tutor_disponible'] ?? false))
            <p class="td-card-state">No se pudo consultar el tutor del periodo seleccionado.</p>
        @elseif(!$tutor)
            <p class="td-card-state">Sin tutor asignado en el periodo seleccionado.</p>
        @else
            <p class="td-card-state">{{ mb_convert_case(trim($tutor['nombre']), MB_CASE_TITLE, 'UTF-8') }}</p>
            @if($tutor['grupo'] !== null && trim($tutor['grupo']) !== '')
                <p class="td-muted">Grupo de tutoría · {{ $tutor['grupo'] }}</p>
            @endif
        @endif
        @if($urlTutorias)
            <a class="td-link" href="{{ $urlTutorias }}">Abrir Tutorías</a>
        @endif
    </section>
</div>
