@extends('layouts.panel')
@section('title', 'Canalización por reprobación')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <style>
        .cr-semaforo-verde { background: #dff0d8 !important; }
        .cr-semaforo-amarillo { background: #fcf8e3 !important; }
        .cr-semaforo-rojo { background: #f2dede !important; }
        .cr-badge { display:inline-block; padding: 5px 9px; border-radius: 12px; font-weight: bold; }
        .cr-badge-verde { background:#5cb85c; color:white; }
        .cr-badge-amarillo { background:#f0ad4e; color:white; }
        .cr-badge-rojo { background:#d9534f; color:white; }
        .cr-table-small td, .cr-table-small th { font-size: 12px; vertical-align: middle !important; }
        .cr-card-number { font-size: 24px; font-weight: bold; }
        .cr-muted { color: #777; }
        .cr-text-wrap { white-space: normal; word-break: normal; overflow-wrap: break-word; }
        .cr-panel-title { font-weight: bold; }
    </style>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-full tw:lg:ml-[8.3333%] tw:px-2">
            <x-panel.encabezado titulo="CANALIZACIÓN POR REPROBACIÓN" :migas="['Canalización' => null]" />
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
        @php
            $normalizarArea = function ($valor) {
                $valor = trim((string) $valor);
                $valor = strtr($valor, array(
                    'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
                    'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
                    'Ñ' => 'n', 'ñ' => 'n'
                ));

                return strtolower($valor);
            };

            $areaPedagogiaCanalizacion = null;
            foreach ($areasAtencion as $areaAtencionTmp) {
                $nombre = preg_replace('/\s+/', ' ', $normalizarArea($areaAtencionTmp->nombre));
                if (in_array($nombre, array('pedagogia'), true)) {
                    $areaPedagogiaCanalizacion = $areaAtencionTmp;
                    break;
                }
            }
        @endphp

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-full tw:lg:ml-[8.3333%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                        <strong>Datos del tutor</strong>
                    </div>
                    <div class="tw:p-5 tw:sm:p-6">
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <strong>Tutor:</strong><br>
                                {{ $contexto['personal']->nombre }}
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <strong>Periodo académico vigente:</strong><br>
                                {{ $contexto['periodo']->periodo }}
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <strong>Carrera(s) / Grupo(s):</strong><br>
                                {{ $contexto['periodo']->carreras }}<br>
                                <small>Grupo tutoría: {{ $contexto['periodo']->grupos }}</small>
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
                        <strong>Estudiantes asignados al tutor con unidades reprobadas</strong>
                    </div>
                    <div class="tw:p-5 tw:sm:p-6">
                        <p>
                            <span class="cr-badge cr-badge-verde">Verde: 1 asignatura</span>
                            <span class="cr-badge cr-badge-amarillo">Amarillo: 2 asignaturas</span>
                            <span class="cr-badge cr-badge-rojo">Rojo: más de 2 asignaturas</span>
                        </p>

                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800">
                            Este módulo registra la canalización inicial del estudiante desde la pantalla principal. La canalización se enviará siempre a Pedagogía general y la fecha se guarda automáticamente al canalizar.
                        </div>

                        @if($causasReprobacion->isEmpty() || !$areaPedagogiaCanalizacion)
                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-amber-200 tw:bg-amber-50 tw:dark:bg-amber-500/15 tw:text-amber-800">
                                Faltan causas de reprobación activas o el área Pedagogía general no existe en el catálogo. El sistema también requiere un área activa de Tutoría/Tutorías como origen.
                            </div>
                        @endif

                        <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="cr-table-small tw-tabla tw-tabla-bordes tw-tabla-rayas">
                                <thead>
                                <tr class="tw:text-gray-800 tw:dark:text-white/90" style="background: #dddddd">
                                    <th class="tw:text-center">No. cuenta</th>
                                    <th class="tw:text-center">Estudiante</th>
                                    <th class="tw:text-center">Carrera</th>
                                    <th class="tw:text-center">Grupo tutoría</th>
                                    <th class="tw:text-center">Asignaturas reprobadas</th>
                                    <th class="tw:text-center">Detalle de reprobación</th>
                                    <th class="tw:text-center">Semáforo</th>
                                    <th class="tw:text-center">Estado</th>
                                    <th class="tw:text-center">Acción</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($alumnos as $alumno)
                                    <tr class="cr-semaforo-{{ $alumno->semaforo }}">
                                        <td class="tw:text-center">{{ $alumno->cuenta }}</td>
                                        <td class="cr-text-wrap">
                                            <strong>{{ $alumno->alumno }}</strong>
                                        </td>
                                        <td class="cr-text-wrap">{{ $alumno->carrera }}</td>
                                        <td class="tw:text-center">{{ $alumno->grupo_tutoria }}</td>
                                        <td class="tw:text-center">
                                            <strong>{{ $alumno->asignaturas_reprobadas }}</strong><br>
                                            <small>{{ $alumno->asignaturas }}</small>
                                        </td>
                                        <td class="cr-text-wrap">{{ $alumno->detalle_reprobacion }}</td>
                                        <td class="tw:text-center">
                                            <span class="cr-badge cr-badge-{{ $alumno->semaforo }}">
                                                {{ strtoupper($alumno->semaforo) }}
                                            </span>
                                        </td>
                                        <td class="tw:text-center">
                                            @if((int)$alumno->canalizaciones_periodo > 0)
                                                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-600">Canalizado</span><br>
                                                <small>
                                                    Última área: {{ $alumno->ultima_area_destino }}<br>
                                                    Fecha: {{ $alumno->fecha_ultima_canalizacion }}
                                                </small>
                                            @else
                                                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-gray-100 tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300">Sin canalizar</span>
                                            @endif
                                        </td>
                                        <td class="tw:text-center">
                                            <button type="button"
                                                    class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm"
                                                    data-id-periodo="{{ $alumno->id_periodo }}"
                                                    data-id-carrera="{{ $alumno->id_carrera }}"
                                                    data-id-alumno="{{ $alumno->id_alumno }}"
                                                    data-id-asigna-generacion="{{ $alumno->id_asigna_generacion }}"
                                                    data-id-asigna-tutor="{{ $alumno->id_asigna_tutor }}"
                                                    data-alumno="{{ e($alumno->alumno) }}"
                                                    data-cuenta="{{ e($alumno->cuenta) }}"
                                                    data-carrera="{{ e($alumno->carrera) }}"
                                                    data-grupo="{{ e($alumno->grupo_tutoria) }}"
                                                    data-asignaturas="{{ e($alumno->asignaturas) }}"
                                                    data-detalle="{{ e($alumno->detalle_reprobacion) }}"
                                                    data-semaforo="{{ e($alumno->semaforo) }}"
                                                    onclick="abrirModalCanalizacion(this)"
                                                    {{ $causasReprobacion->isEmpty() || !$areaPedagogiaCanalizacion ? 'disabled' : '' }}>
                                                <span class="fa fa-share"></span> Canalizar
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="tw:text-center">
                                            No hay estudiantes asignados al tutor con unidades reprobadas en el periodo académico vigente.
                                        </td>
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

        <x-panel.modal id="modalCanalizacion" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="modalCanalizacionLabel">
                    <form method="POST" action="{{ route('canalizacion_reprobacion_principal.guardar') }}">
                        {{ csrf_field() }}

                        <div class="tw:px-6 tw:pt-6 tw:pr-14">
                            
                            <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="modalCanalizacionLabel">Canalizar estudiante</h4>
                        </div>

                        <div class="tw-modal-cuerpo">
                            <input type="hidden" name="id_periodo" id="modal_id_periodo">
                            <input type="hidden" name="id_carrera" id="modal_id_carrera">
                            <input type="hidden" name="id_alumno" id="modal_id_alumno">
                            <input type="hidden" name="id_asigna_generacion" id="modal_id_asigna_generacion">
                            <input type="hidden" name="id_asigna_tutor" id="modal_id_asigna_tutor">

                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-amber-200 tw:bg-amber-50 tw:dark:bg-amber-500/15 tw:text-amber-800">
                                <strong id="modal_alumno"></strong><br>
                                Cuenta: <span id="modal_cuenta"></span><br>
                                Carrera: <span id="modal_carrera"></span><br>
                                Grupo tutoría: <span id="modal_grupo"></span><br>
                                Semáforo: <span id="modal_semaforo"></span>
                            </div>

                            <div class="tw:mb-4">
                                <label>Asignaturas reprobadas</label>
                                <div class="well-sm tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:p-5" id="modal_asignaturas"></div>
                            </div>

                            <div class="tw:mb-4">
                                <label>Detalle de reprobación</label>
                                <div class="well-sm tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:p-5" id="modal_detalle"></div>
                            </div>

                            <div class="tw:mb-4">
                                <label>Causa de reprobación</label>
                                <select name="id_causa_reprobacion" id="modal_id_causa_reprobacion" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                    <option value="">Seleccione una causa</option>
                                    @foreach($causasReprobacion as $causa)
                                        @php
                                            $idCausaOpcion = isset($causa->id_causa_reprobacion)
                                                ? $causa->id_causa_reprobacion
                                                : (isset($causa->id_ar_causa) ? $causa->id_ar_causa : '');
                                        @endphp
                                        <option value="{{ $idCausaOpcion }}">
                                            {{ $causa->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="tw:mb-4">
                                <label>Área de canalización</label>
                                <input type="hidden" name="id_area_destino" id="modal_id_area_destino" value="{{ $areaPedagogiaCanalizacion ? $areaPedagogiaCanalizacion->id_area_atencion : '' }}">
                                <select id="modal_id_area_destino_visual" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" disabled>
                                    @if($areaPedagogiaCanalizacion)
                                        <option value="{{ $areaPedagogiaCanalizacion->id_area_atencion }}" selected>
                                            {{ $areaPedagogiaCanalizacion->nombre }}
                                        </option>
                                    @else
                                        <option value="" selected>Pedagogía general no disponible</option>
                                    @endif
                                </select>
                                <p class="tw:mt-1 tw:block tw:text-xs tw:text-gray-500 tw:dark:text-gray-400">La canalización inicial desde tutoría se envía exclusivamente a Pedagogía general.</p>
                            </div>

                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800">
                                Al guardar, el sistema registrará automáticamente la fecha y hora de canalización. No se capturan observaciones ni seguimiento en este módulo.
                            </div>
                        </div>

                        <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
                                <span class="fa fa-floppy-o"></span> Guardar canalización
                            </button>
                        </div>
                    </form>
                
            
        </x-panel.modal>

        <script type="text/javascript">
            function abrirModalCanalizacion(btn) {
                var $btn = $(btn);

                $('#modal_id_periodo').val($btn.data('id-periodo'));
                $('#modal_id_carrera').val($btn.data('id-carrera'));
                $('#modal_id_alumno').val($btn.data('id-alumno'));
                $('#modal_id_asigna_generacion').val($btn.data('id-asigna-generacion'));
                $('#modal_id_asigna_tutor').val($btn.data('id-asigna-tutor'));

                $('#modal_alumno').text($btn.data('alumno') || '');
                $('#modal_cuenta').text($btn.data('cuenta') || '');
                $('#modal_carrera').text($btn.data('carrera') || '');
                $('#modal_grupo').text($btn.data('grupo') || '');
                $('#modal_semaforo').text(String($btn.data('semaforo') || '').toUpperCase());
                $('#modal_asignaturas').text($btn.data('asignaturas') || 'Sin asignaturas registradas.');
                $('#modal_detalle').text($btn.data('detalle') || 'Sin detalle registrado.');

                $('#modal_id_causa_reprobacion').val('');
                $('#modal_id_area_destino').val('{{ $areaPedagogiaCanalizacion ? $areaPedagogiaCanalizacion->id_area_atencion : '' }}');
                $('#modal_id_area_destino_visual').val('{{ $areaPedagogiaCanalizacion ? $areaPedagogiaCanalizacion->id_area_atencion : '' }}');

                $('#modalCanalizacion').modal('show');
            }
        </script>
    @endif
</div>
@endsection
