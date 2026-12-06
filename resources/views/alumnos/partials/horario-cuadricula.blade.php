<section class="horario-documento" aria-label="Horario semanal del estudiante">
    <div class="horario-encabezado">
        <img class="horario-logo horario-logo-claro" src="{{ asset(config('tesvb.logo')) }}" alt="TESVB">
        <img class="horario-logo horario-logo-oscuro" src="{{ asset(config('tesvb.logo_oscuro')) }}" alt="TESVB">
        <h2>TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO</h2>
        <p class="horario-grupo">GRUPO DEL ESTUDIANTE: {{ $alumno->grupo }}</p>
    </div>
    <p class="horario-vigencia"><strong>VIGENCIA DEL {{ \Illuminate\Support\Carbon::parse($periodo->fecha_inicio)->format('d/m/Y') }} AL {{ \Illuminate\Support\Carbon::parse($periodo->fecha_termino)->format('d/m/Y') }}</strong></p>
    <div class="horario-scroll" tabindex="0" role="region" aria-label="Cuadrícula semanal; desplázate horizontalmente para ver todos los días">
        <table class="horario-tabla">
            <thead><tr>
                <th class="horario-hora" scope="col">Hora y día</th>
                @foreach($dias as $dia)<th scope="col">{{ $dia }}</th>@endforeach
                <th class="horario-total" scope="col">Totales</th>
            </tr></thead>
            <tbody>
            @foreach($horas as $hora)
                @php($semana = $tabla[$hora] ?? [])
                <tr>
                    <th class="horario-hora" scope="row">{{ $hora }}</th>
                    @foreach($dias as $dia)
                        @php($bloque = $semana[$dia] ?? [])
                        <td @class(['horario-ocupado' => $bloque !== [], 'horario-conflicto' => count($bloque) > 1])>
                            @if(count($bloque) > 1)<strong>Clases superpuestas: solicita revisión.</strong>@endif
                            @foreach($bloque as $clase)
                                <div class="horario-clase">
                                    {{ $clase->materia }}. {{ filled($clase->aula) ? $clase->aula : 'Aula: Por asignar' }}
                                    @if((string) $clase->aprobado !== '1')<span class="horario-aviso">Pendiente de aprobación</span>@endif
                                </div>
                            @endforeach
                        </td>
                    @endforeach
                    <td class="horario-total">{{ array_sum(array_map('count', $semana)) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <p class="horario-nota">Totales: clases registradas en cada franja durante la semana. Los espacios vacíos no tienen clases.</p>
    <div class="horario-docentes">
        <table>
            <caption>Materias y docentes de tu horario</caption>
            <thead><tr><th scope="col">MATERIA</th><th scope="col">DOCENTE</th><th scope="col" class="horario-total">GRUPO</th></tr></thead>
            <tbody>
            @foreach($materiasDocentes as $materia)
                <tr><td>{{ $materia->materia }}</td><td>{{ $materia->docente }}</td><td class="horario-total">{{ $materia->grupo }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
