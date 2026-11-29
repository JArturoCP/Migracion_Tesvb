@extends('layouts.panel')
@section('title', 'Análisis de reprobación')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <style>
        .ar-semaforo-sin_riesgo { background: #f9f9f9 !important; }
        .ar-semaforo-verde { background: #dff0d8 !important; }
        .ar-semaforo-amarillo { background: #fcf8e3 !important; }
        .ar-semaforo-rojo { background: #f2dede !important; }
        .ar-badge { display:inline-block; padding: 5px 9px; border-radius: 12px; font-weight: bold; }
        .ar-badge-sin_riesgo { background:#777; color:white; }
        .ar-badge-verde { background:#5cb85c; color:white; }
        .ar-badge-amarillo { background:#f0ad4e; color:white; }
        .ar-badge-rojo { background:#d9534f; color:white; }
        .ar-table-small td, .ar-table-small th { font-size: 12px; vertical-align: middle !important; }
    </style>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-full tw:lg:ml-[8.3333%] tw:px-2">
            <x-panel.encabezado titulo="ANÁLISIS DE REPROBACIÓN" :migas="['Análisis de reprobación' => null]" />
        </div>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-full tw:lg:ml-[8.3333%] tw:px-2">
            @if(session('success'))
                <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-green-200 tw:bg-green-50 tw:dark:bg-green-500/15 tw:text-green-800 tw:dark:text-green-300">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700">
                    <strong>Revisa la información:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    @if(!$contexto['permitido'])
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700 tw:text-center">
                    <h4>No se puede mostrar el módulo</h4>
                    <p>{{ $contexto['mensaje'] }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-full tw:lg:ml-[8.3333%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4"><strong>Filtros</strong></div>
                    <div class="tw:p-5 tw:sm:p-6">
                        <form method="GET" action="{{ route('j_carrera.analisis_reprobacion.index') }}">
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>Periodo</label>
                                    <select name="id_periodo" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" onchange="this.form.submit()">
                                        @foreach($periodos as $periodo)
                                            <option value="{{ $periodo->id_periodo }}" {{ (int)$filtros['id_periodo'] === (int)$periodo->id_periodo ? 'selected' : '' }}>
                                                {{ $periodo->periodo }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>Programa educativo</label>
                                    <select name="id_carrera" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" onchange="this.form.submit()">
                                        @foreach($carreras as $carrera)
                                            <option value="{{ $carrera->id_carrera }}" {{ (int)$filtros['id_carrera'] === (int)$carrera->id_carrera ? 'selected' : '' }}>
                                                {{ $carrera->carrera }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>Asignatura</label>
                                    <select name="id_materia" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" onchange="this.form.submit()">
                                        <option value="">Todas</option>
                                        @foreach($materias->unique('id_materia') as $materia)
                                            <option value="{{ $materia->id_materia }}" {{ (int)$filtros['id_materia'] === (int)$materia->id_materia ? 'selected' : '' }}>
                                                {{ $materia->materia }} {{ $materia->clave ? '(' . $materia->clave . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>Grupo</label>
                                    <select name="grupo" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" onchange="this.form.submit()">
                                        <option value="">Todos</option>
                                            <?php $materiasParaGrupo = $filtros['id_materia'] ? $materias->where('id_materia', $filtros['id_materia']) : $materias; ?>
                                        @foreach($materiasParaGrupo->unique('grupo') as $materiaGrupo)
                                            <option value="{{ $materiaGrupo->grupo }}" {{ (int)$filtros['grupo'] === (int)$materiaGrupo->grupo ? 'selected' : '' }}>
                                                {{ $materiaGrupo->grupo }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" style="margin-top: 15px">
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>Unidad</label>
                                    <select name="id_unidad" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                                        <option value="">Todas</option>
                                        @foreach($unidades as $unidad)
                                            <option value="{{ $unidad->id_unidad }}" {{ (int)$filtros['id_unidad'] === (int)$unidad->id_unidad ? 'selected' : '' }}>
                                                Unidad {{ $unidad->id_unidad }} {{ $unidad->descripcion ? '- ' . $unidad->descripcion : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="tw:w-full tw:lg:w-5/12 tw:px-2" style="margin-top: 24px">
                                    <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
                                        <span class="fa fa-search"></span> Consultar
                                    </button>
                                    <a href="{{ route('j_carrera.analisis_reprobacion.index') }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Limpiar</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-full tw:lg:ml-[8.3333%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4"><strong>Resumen por asignatura</strong></div>
                    <div class="tw:p-5 tw:sm:p-6">
                        <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="ar-table-small tw-tabla tw-tabla-bordes tw-tabla-rayas">
                                <thead>
                                <tr class="tw:text-gray-800 tw:dark:text-white/90" style="background: #dddddd">
                                    <th class="tw:text-center">Asignatura</th>
                                    <th class="tw:text-center">Grupo</th>
                                    <th class="tw:text-center">Docente</th>
                                    <th class="tw:text-center">Inscritos</th>
                                    <th class="tw:text-center">Reprobados</th>
                                    <th class="tw:text-center">% Reprobación</th>
                                    <th class="tw:text-center">Gráfica</th>
                                    <th class="tw:text-center">Corte</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($resumenMaterias as $resumen)
                                        <?php
                                        $docenteIds = explode(',', (string) $resumen->docentes_ids);
                                        $docenteId = count($docenteIds) && $docenteIds[0] !== '' ? (int) $docenteIds[0] : 0;
                                        $porcentaje = (float) $resumen->porcentaje_reprobacion;
                                        $clasePorcentaje = $porcentaje < 10 ? 'label-success' : ($porcentaje == 10 ? 'label-warning' : 'label-danger');
                                        ?>
                                    <tr>
                                        <td><strong>{{ $resumen->materia }}</strong><br><small>{{ $resumen->clave }}</small></td>
                                        <td class="tw:text-center">{{ $resumen->grupo }}</td>
                                        <td>{{ $resumen->docentes ?: 'Sin docente identificado' }}</td>
                                        <td class="tw:text-center">{{ $resumen->total_inscritos }}</td>
                                        <td class="tw:text-center">{{ $resumen->total_reprobados }}</td>
                                        <td class="tw:text-center"><span class="{{ $clasePorcentaje }} tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium">{{ number_format($porcentaje, 2) }}%</span></td>
                                        <td class="tw:text-center">
                                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm" onclick="cargarGrafica({{ $resumen->id_materia }}, '{{ addslashes($resumen->materia) }}', {{ (int)$resumen->grupo }})">
                                                <span class="fa fa-bar-chart"></span>
                                            </button>
                                        </td>
                                        <td class="tw:text-center">
                                            @if($filtros['id_materia'] && $filtros['grupo'])
                                                <form method="POST" action="{{ route('j_carrera.analisis_reprobacion.corte') }}" style="display: inline">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="id_periodo" value="{{ $filtros['id_periodo'] }}">
                                                    <input type="hidden" name="id_carrera" value="{{ $filtros['id_carrera'] }}">
                                                    <input type="hidden" name="id_materia" value="{{ $resumen->id_materia }}">
                                                    <input type="hidden" name="grupo" value="{{ $resumen->grupo }}">
                                                    <input type="hidden" name="id_unidad" value="{{ $filtros['id_unidad'] ?: 0 }}">
                                                    <input type="hidden" name="id_personal_docente" value="{{ $docenteId }}">
                                                    <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm" title="Guardar corte histórico">
                                                        <span class="fa fa-floppy-o"></span>
                                                    </button>
                                                </form>
                                            @else
                                                <small>Seleccione asignatura y grupo</small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="tw:text-center">No hay información para los filtros seleccionados.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-full tw:lg:ml-[8.3333%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:lg:w-8/12 tw:w-full tw:px-2">
                                <strong>Estudiantes con unidades o asignaturas reprobadas</strong>
                            </div>
                            <div class="tw:lg:w-4/12 tw:w-full tw:text-right tw:px-2">
                                @php
                                    $parametrosExcel = array(
                                        'id_periodo' => (int) ($filtros['id_periodo'] ?? 0),
                                        'id_carrera' => (int) ($filtros['id_carrera'] ?? 0),
                                    );

                                    if (!empty($filtros['id_materia'])) {
                                        $parametrosExcel['id_materia'] = (int) $filtros['id_materia'];
                                    }

                                    if (!empty($filtros['grupo'])) {
                                        $parametrosExcel['grupo'] = (int) $filtros['grupo'];
                                    }

                                    if (!empty($filtros['id_unidad'])) {
                                        $parametrosExcel['id_unidad'] = (int) $filtros['id_unidad'];
                                    }
                                @endphp
                                <a href="{{ route('j_carrera.analisis_reprobacion.exportar_reprobados', $parametrosExcel) }}"
                                   class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm"
                                   title="Descargar información de estudiantes reprobados en Excel">
                                    <span class="fa fa-download"></span>
                                    Descargar Excel
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="tw:p-5 tw:sm:p-6">
                        <p>
                            <span class="ar-badge ar-badge-verde">Verde: 1 asignatura</span>
                            <span class="ar-badge ar-badge-amarillo">Amarillo: 2 asignaturas</span>
                            <span class="ar-badge ar-badge-rojo">Rojo: más de 2 asignaturas</span>
                        </p>

                        @php
                            $alumnosRiesgoAgrupados = $alumnosRiesgo->groupBy('id_alumno');
                        @endphp

                        <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="ar-table-small tw-tabla tw-tabla-bordes tw-tabla-rayas">
                                <thead>
                                <tr class="tw:text-gray-800 tw:dark:text-white/90" style="background: #dddddd">
                                    <th class="tw:text-center">No. Cuenta</th>
                                    <th class="tw:text-center">Estudiante</th>
                                    <th class="tw:text-center">Asignatura</th>
                                    <th class="tw:text-center">Grupo</th>
                                    <th class="tw:text-center">Unidad</th>
                                    <th class="tw:text-center">Calificación</th>
                                    <th class="tw:text-center">No. asignaturas reprobadas</th>
                                    <th class="tw:text-center">Semáforo</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($alumnosRiesgoAgrupados as $idAlumno => $filasAlumno)
                                    @php
                                        /*
                                         * Se conserva una sola fila visual por estudiante y se subagrupa por
                                         * asignatura/grupo para evitar repetir el nombre de la asignatura cuando
                                         * el estudiante reprueba varias unidades de la misma materia.
                                         */
                                        $alumnoPrincipal = $filasAlumno->first();
                                        $rowspanAlumno = $filasAlumno->count();
                                        $filasPorAsignaturaGrupo = $filasAlumno->groupBy(function ($fila) {
                                            return $fila->id_materia . '_' . $fila->grupo;
                                        });
                                        $primeraFilaAlumno = true;
                                    @endphp

                                    @foreach($filasPorAsignaturaGrupo as $grupoAsignatura => $filasAsignatura)
                                        @php
                                            $asignaturaPrincipal = $filasAsignatura->first();
                                            $rowspanAsignatura = $filasAsignatura->count();
                                        @endphp

                                        @php
                                            $primeraFilaAsignatura = true;
                                        @endphp

                                        @foreach($filasAsignatura as $alumno)
                                            <tr class="ar-semaforo-{{ $alumnoPrincipal->semaforo }}">
                                                @if($primeraFilaAlumno)
                                                    <td class="tw:text-center" rowspan="{{ $rowspanAlumno }}">
                                                        {{ $alumnoPrincipal->cuenta }}
                                                    </td>

                                                    <td rowspan="{{ $rowspanAlumno }}">
                                                        <strong>{{ $alumnoPrincipal->estudiante }}</strong>

                                                        @if($alumnoPrincipal->semaforo === 'amarillo' || $alumnoPrincipal->semaforo === 'rojo')
                                                            <br><br>
                                                            <button type="button"
                                                                    class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-1 tw:px-2 tw:py-1 tw:text-xs"
                                                                    data-id-alumno="{{ $alumnoPrincipal->id_alumno }}"
                                                                    data-estudiante="{{ e($alumnoPrincipal->estudiante) }}"
                                                                    data-semaforo="{{ e($alumnoPrincipal->semaforo) }}"
                                                                    data-materias="{{ e($alumnoPrincipal->materias_reprobadas) }}"
                                                                    data-estrategia="{{ e($alumnoPrincipal->estrategia_registrada ?? '') }}"
                                                                    data-seguimiento="{{ e($alumnoPrincipal->seguimiento_registrado ?? '') }}"
                                                                    data-responsable="{{ e($alumnoPrincipal->responsable_texto ?? '') }}"
                                                                    data-fecha-compromiso="{{ e($alumnoPrincipal->fecha_compromiso ?? '') }}"
                                                                    data-fecha-seguimiento="{{ e($alumnoPrincipal->fecha_seguimiento ?? '') }}"
                                                                    onclick="abrirModalEstrategia(this)">
                                                                {{ $alumnoPrincipal->id_ar_estrategia ? 'Actualizar' : 'Registrar' }} estrategia
                                                            </button>

                                                            @if($alumnoPrincipal->id_ar_estrategia)
                                                                <br>
                                                                <button type="button"
                                                                        class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-1 tw:px-2 tw:py-1 tw:text-xs"
                                                                        style="margin-top:5px;"
                                                                        data-estudiante="{{ e($alumnoPrincipal->estudiante) }}"
                                                                        data-semaforo="{{ e($alumnoPrincipal->semaforo) }}"
                                                                        data-materias="{{ e($alumnoPrincipal->materias_reprobadas) }}"
                                                                        data-estrategia="{{ e($alumnoPrincipal->estrategia_registrada ?? '') }}"
                                                                        data-seguimiento="{{ e($alumnoPrincipal->seguimiento_registrado ?? '') }}"
                                                                        data-responsable="{{ e($alumnoPrincipal->responsable_texto ?? '') }}"
                                                                        data-fecha-compromiso="{{ e($alumnoPrincipal->fecha_compromiso ?? '') }}"
                                                                        data-fecha-seguimiento="{{ e($alumnoPrincipal->fecha_seguimiento ?? '') }}"
                                                                        data-estado="{{ e($alumnoPrincipal->estado_estrategia) }}"
                                                                        data-evidencia-url="{{ !empty($alumnoPrincipal->evidencia_ruta) ? asset($alumnoPrincipal->evidencia_ruta) : '' }}"
                                                                        data-evidencia-nombre="{{ e($alumnoPrincipal->evidencia_nombre ?? '') }}"
                                                                        onclick="abrirModalVerSeguimiento(this)">
                                                                    Ver estrategia
                                                                </button>

                                                                <br><small>Estado: {{ $alumnoPrincipal->estado_estrategia }}</small>
                                                            @endif
                                                        @endif
                                                    </td>
                                                @endif

                                                @if($primeraFilaAsignatura)
                                                    <td rowspan="{{ $rowspanAsignatura }}">
                                                        {{ $asignaturaPrincipal->materia }}
                                                        <br>
                                                        <small>Semestre: {{ $asignaturaPrincipal->id_semestre }}</small>
                                                    </td>
                                                    <td class="tw:text-center" rowspan="{{ $rowspanAsignatura }}">{{ $asignaturaPrincipal->grupo }}</td>
                                                @endif

                                                <td class="tw:text-center">{{ $alumno->id_unidad }}</td>
                                                <td class="tw:text-center"><strong>{{ $alumno->calificacion }}</strong></td>

                                                @if($primeraFilaAlumno)
                                                    <td class="tw:text-center" rowspan="{{ $rowspanAlumno }}">
                                                        {{ $alumnoPrincipal->materias_reprobadas }}
                                                    </td>

                                                    <td class="tw:text-center" rowspan="{{ $rowspanAlumno }}">
                                                        <span class="ar-badge ar-badge-{{ $alumnoPrincipal->semaforo }}">
                                                            {{ strtoupper($alumnoPrincipal->semaforo) }}
                                                        </span>
                                                    </td>
                                                @endif

                                                @php
                                                    $primeraFilaAlumno = false;
                                                    $primeraFilaAsignatura = false;
                                                @endphp
                                            </tr>
                                        @endforeach
                                    @endforeach

                                @empty
                                    <tr>
                                        <td colspan="8" class="tw:text-center">No hay estudiantes reprobados en los filtros seleccionados.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-panel.modal id="modalGraficaReprobacion" tamano="lg" sin-relleno clase-cerrar="close" aria-labelledby="modalGraficaLabel">
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="modalGraficaLabel">Comparativo histórico</h4>
                    </div>
                    <div class="tw-modal-cuerpo"><div id="contenedorGraficaReprobacion"><div class="tw:text-center">Cargando...</div></div></div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6"><button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button></div>
                
            
        </x-panel.modal>

        <x-panel.modal id="modalEstrategiaReprobacion" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="modalEstrategiaLabel">
                    <form method="POST" action="{{ route('j_carrera.analisis_reprobacion.estrategia') }}" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="tw:px-6 tw:pt-6 tw:pr-14">
                            
                            <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="modalEstrategiaLabel">Estrategia de seguimiento</h4>
                        </div>
                        <div class="tw-modal-cuerpo">
                            <input type="hidden" name="id_periodo" value="{{ $filtros['id_periodo'] }}">
                            <input type="hidden" name="id_carrera" value="{{ $filtros['id_carrera'] }}">
                            <input type="hidden" name="id_alumno" id="modal_id_alumno">

                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-amber-200 tw:bg-amber-50 tw:dark:bg-amber-500/15 tw:text-amber-800">
                                <strong id="modal_nombre_estudiante"></strong><br>
                                Semáforo: <span id="modal_semaforo"></span> — Asignaturas reprobadas: <span id="modal_materias"></span>
                            </div>

                            <div class="tw:mb-4">
                                <label>Estrategia para disminuir la reprobación</label>
                                <textarea name="estrategia" id="modal_estrategia" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="4" required>{{ old('estrategia') }}</textarea>
                            </div>

                            <div class="tw:mb-4">
                                <label>Seguimiento / observaciones</label>
                                <textarea name="seguimiento" id="modal_seguimiento" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="3">{{ old('seguimiento') }}</textarea>
                            </div>

                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
                                    <div class="tw:mb-4">
                                        <label>Fecha compromiso</label>
                                        <input type="date" name="fecha_compromiso" id="modal_fecha_compromiso" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" value="{{ old('fecha_compromiso') }}">
                                    </div>
                                </div>
                                <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
                                    <div class="tw:mb-4">
                                        <label>Fecha de seguimiento</label>
                                        <input type="date" name="fecha_seguimiento" id="modal_fecha_seguimiento" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" value="{{ old('fecha_seguimiento') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="tw:mb-4">
                                <label>Responsable</label>
                                <input type="text" name="responsable_texto" id="modal_responsable" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" value="{{ old('responsable_texto') }}" placeholder="Nombre del responsable del seguimiento">
                            </div>

                            <div class="tw:mb-4">
                                <label>Archivo de evidencia</label>
                                <input type="file" name="evidencia" id="modal_evidencia" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:dark:text-gray-400 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden">
                                <small>Formatos permitidos: PDF, JPG, PNG, DOC, DOCX. Tamaño máximo: 10 MB. Al actualizar, puedes conservar la evidencia anterior.</small>
                            </div>
                        </div>
                        <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar seguimiento</button>
                        </div>
                    </form>
                
            
        </x-panel.modal>

        <x-panel.modal id="modalVerSeguimiento" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="modalVerSeguimientoLabel">
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="modalVerSeguimientoLabel">Seguimiento del estudiante</h4>
                    </div>
                    <div class="tw-modal-cuerpo">
                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-amber-200 tw:bg-amber-50 tw:dark:bg-amber-500/15 tw:text-amber-800">
                            <strong id="ver_estudiante"></strong><br>
                            Semáforo: <span id="ver_semaforo"></span><br>
                            Asignaturas reprobadas: <span id="ver_materias"></span><br>
                            Estado: <span id="ver_estado"></span>
                        </div>
                        <div class="tw:mb-4"><label>Estrategia registrada</label><div class="well-sm tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:p-5" id="ver_estrategia"></div></div>
                        <div class="tw:mb-4"><label>Seguimiento / observaciones</label><div class="well-sm tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:p-5" id="ver_seguimiento"></div></div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-6/12 tw:px-2"><label>Fecha compromiso</label><div class="well-sm tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:p-5" id="ver_fecha_compromiso"></div></div>
                            <div class="tw:w-full tw:lg:w-6/12 tw:px-2"><label>Fecha seguimiento</label><div class="well-sm tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:p-5" id="ver_fecha_seguimiento"></div></div>
                        </div>
                        <div class="tw:mb-4"><label>Responsable</label><div class="well-sm tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:p-5" id="ver_responsable"></div></div>
                        <div class="tw:mb-4"><label>Evidencia</label><div id="ver_evidencia"></div></div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6"><button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button></div>
                
            
        </x-panel.modal>

        <script type="text/javascript">
            function escaparHtml(texto) {
                return $('<div>').text(texto || '').html();
            }

            function cargarGrafica(idMateria, materia, grupo) {
                var url = '{{ url('/analisis-reprobacion/grafica') }}/' + idMateria
                    + '?id_periodo={{ $filtros['id_periodo'] }}&grupo=' + encodeURIComponent(grupo || '');

                $('#modalGraficaLabel').text('Comparativo histórico: ' + materia);
                $('#contenedorGraficaReprobacion').html('<div class="text-center">Cargando...</div>');
                $('#modalGraficaReprobacion').modal('show');

                $.get(url, function (respuesta) {
                    if (!respuesta.ok) {
                        $('#contenedorGraficaReprobacion').html('<div class="alert alert-danger">' + escaparHtml(respuesta.message) + '</div>');
                        return;
                    }

                    if (!respuesta.data || respuesta.data.length === 0) {
                        $('#contenedorGraficaReprobacion').html('<div class="alert alert-warning">No hay información histórica para esta asignatura.</div>');
                        return;
                    }

                    var html = '<table class="table table-bordered table-striped ar-table-small">' +
                        '<thead><tr style="background:#dddddd;color:black;">' +
                        '<th>Periodo</th><th>Docente(s)</th><th>Inscritos</th><th>Reprobados</th><th>% Reprobación</th><th>Gráfica</th>' +
                        '</tr></thead><tbody>';

                    respuesta.data.forEach(function (item) {
                        var porcentaje = parseFloat(item.porcentaje_reprobacion || 0);
                        html += '<tr>' +
                            '<td>' + escaparHtml(item.periodo) + '</td>' +
                            '<td>' + escaparHtml(item.docentes || 'Sin docente identificado') + '</td>' +
                            '<td class="text-center">' + escaparHtml(item.total_inscritos) + '</td>' +
                            '<td class="text-center">' + escaparHtml(item.total_reprobados) + '</td>' +
                            '<td class="text-center"><strong>' + porcentaje.toFixed(2) + '%</strong></td>' +
                            '<td><div class="progress" style="margin-bottom:0;">' +
                            '<div class="progress-bar" role="progressbar" aria-valuenow="' + porcentaje + '" aria-valuemin="0" aria-valuemax="100" style="width:' + Math.min(porcentaje, 100) + '%;">' + porcentaje.toFixed(2) + '%</div>' +
                            '</div></td>' +
                            '</tr>';
                    });

                    html += '</tbody></table>';
                    $('#contenedorGraficaReprobacion').html(html);
                }).fail(function () {
                    $('#contenedorGraficaReprobacion').html('<div class="alert alert-danger">No se pudo cargar la gráfica.</div>');
                });
            }

            function abrirModalEstrategia(btn) {
                var $btn = $(btn);
                $('#modal_id_alumno').val($btn.data('id-alumno'));
                $('#modal_nombre_estudiante').text($btn.data('estudiante') || '');
                $('#modal_semaforo').text(String($btn.data('semaforo') || '').toUpperCase());
                $('#modal_materias').text($btn.data('materias') || '');
                $('#modal_estrategia').val($btn.data('estrategia') || '');
                $('#modal_seguimiento').val($btn.data('seguimiento') || '');
                $('#modal_responsable').val($btn.data('responsable') || '');
                $('#modal_fecha_compromiso').val($btn.data('fecha-compromiso') || '');
                $('#modal_fecha_seguimiento').val($btn.data('fecha-seguimiento') || '');
                $('#modal_evidencia').val('');
                $('#modalEstrategiaReprobacion').modal('show');
            }

            function abrirModalVerSeguimiento(btn) {
                var $btn = $(btn);
                $('#ver_estudiante').text($btn.data('estudiante') || '');
                $('#ver_semaforo').text(String($btn.data('semaforo') || '').toUpperCase());
                $('#ver_materias').text($btn.data('materias') || '');
                $('#ver_estado').text($btn.data('estado') || '');
                $('#ver_estrategia').text($btn.data('estrategia') || 'Sin estrategia registrada.');
                $('#ver_seguimiento').text($btn.data('seguimiento') || 'Sin seguimiento registrado.');
                $('#ver_fecha_compromiso').text($btn.data('fecha-compromiso') || 'Sin fecha registrada.');
                $('#ver_fecha_seguimiento').text($btn.data('fecha-seguimiento') || 'Sin fecha registrada.');
                $('#ver_responsable').text($btn.data('responsable') || 'Sin responsable registrado.');

                var evidenciaUrl = $btn.data('evidencia-url');
                var evidenciaNombre = $btn.data('evidencia-nombre') || 'Ver evidencia';

                if (evidenciaUrl) {
                    $('#ver_evidencia').html('<a href="' + evidenciaUrl + '" target="_blank" class="btn btn-success btn-sm">' + escaparHtml(evidenciaNombre) + '</a>');
                } else {
                    $('#ver_evidencia').html('<span class="text-muted">Sin evidencia registrada.</span>');
                }

                $('#modalVerSeguimiento').modal('show');
            }
        </script>
    @endif
</div>
@endsection
