@extends('layouts.panel')
@section('title', 'Áreas de atención')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <?php
    $diasSemana = array(
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo',
    );

    $nombreAreaVisual = function($nombre) {
        $normalizado = strtolower(trim(strtr($nombre, array(
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Ñ' => 'n', 'ñ' => 'n'
        ))));

        if ($normalizado === 'pedagogia') {
            return 'Pedagogía general';
        }

        return $nombre;
    };

    $horasInicio = array();
    for ($h = 7; $h <= 19; $h++) {
        $horasInicio[] = sprintf('%02d:00', $h);
    }

    $horasFin = array();
    for ($h = 8; $h <= 20; $h++) {
        $horasFin[] = sprintf('%02d:00', $h);
    }
    ?>

    <style>
        .panel-area-atencion {
            border-radius: 6px;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
        }
        .panel-area-atencion .panel-heading {
            font-weight: bold;
            font-size: 16px;
        }
        .panel-area-atencion .area-encabezado {
            cursor: pointer;
            width: 100%;
            background: transparent;
            border: 0;
            text-align: center;
            padding: 0;
            color: inherit;
        }
        .panel-area-atencion .area-encabezado:focus { outline: 2px solid #337ab7; }
        .panel-area-atencion .indicador-area { float: right; }
        .resultado-personal {
            border: 1px solid #ddd;
            border-radius: 4px;
            background: #fff;
            max-height: 220px;
            overflow-y: auto;
            display: none;
            position: absolute;
            z-index: 9999;
            width: 95%;
        }
        .resultado-personal a {
            display: block;
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
            color: #333;
            text-decoration: none;
        }
        .resultado-personal a:hover {
            background: #f5f5f5;
        }
        .responsable-card {
            background: #f7f7f7;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 12px;
        }
        .responsable-card.responsable-principal {
            border-left: 5px solid #337ab7;
        }
        .responsable-card.responsable-apoyo {
            border-left: 5px solid #5bc0de;
        }
        .sin-responsable {
            color: #a94442;
            font-weight: bold;
        }
        .tabla-horarios th,
        .tabla-horarios td {
            vertical-align: middle !important;
        }
        .badge-responsables {
            background: #337ab7;
            font-size: 12px;
        }
        .bloque-horarios-responsable {
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 15px;
            background: #fff;
        }
        .titulo-responsable-horario {
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        .area-badge {
            display:inline-block;
            margin-left:5px;
            font-size:11px;
        }
        .panel-alta-area {
            border-left:5px solid #337ab7;
        }
        .area-descripcion {
            color:#666;
            font-size:12px;
            margin-top:6px;
        }
        .area-opciones label {
            margin-right:14px;
            font-weight: normal;
        }
    </style>

    <div class="tw:w-full">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-full tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4 tw:text-center">
                        <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">GESTIÓN DE ÁREAS DE ATENCIÓN A ESTUDIANTES</h3>
                    </div>
                    <div class="tw:p-5 tw:sm:p-6">
                        <p class="tw:text-gray-500 tw:dark:text-gray-400 tw:text-center">
                            Desarrollo Académico puede asignar uno o varios responsables por área/periodo y capturar horarios de atención por cada responsable. Cada horario registrado representa una cita completa y solo puede ocuparse por un estudiante en una fecha específica. La captura se realiza únicamente por horas completas de 07:00 a 20:00.
                        </p>

                        @if(session('success'))
                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-green-200 tw:bg-green-50 tw:dark:bg-green-500/15 tw:text-green-800 tw:dark:text-green-300">{{ session('success') }}</div>
                        @endif

                        @if(session('error'))
                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700">{{ session('error') }}</div>
                        @endif

                        @if($errors->any())
                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700">
                                <strong>Revisa la información capturada:</strong>
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(!$periodoActual)
                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-amber-200 tw:bg-amber-50 tw:dark:bg-amber-500/15 tw:text-amber-800">No se encontró un periodo vigente para la fecha del sistema. Selecciona un periodo para consultar información histórica.</div>
                        @endif
                        <form method="GET" action="{{ route('desarrollo_academico.areas_atencion.index') }}" class="tw:flex tw:flex-wrap tw:items-center tw:gap-3 tw:text-center">
                            <div class="tw:mb-4">
                                <label for="id_periodo">Periodo:</label>
                                <select name="id_periodo" id="id_periodo" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" onchange="this.form.submit()">
                                    <option value="" {{ !$periodoSeleccionado ? 'selected' : '' }}>Selecciona un periodo</option>
                                    @foreach($periodos as $periodo)
                                        <option value="{{ $periodo->id_periodo }}" {{ $periodoSeleccionado == $periodo->id_periodo ? 'selected' : '' }}>
                                            {{ $periodo->periodo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-full tw:px-2">
                <div class="panel-alta-area tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                        <strong>Alta dinámica de área de atención</strong>
                    </div>
                    <div class="tw:p-5 tw:sm:p-6">
                        <p class="tw:text-gray-500 tw:dark:text-gray-400">
                            Las áreas registradas aquí se integran automáticamente al flujo de PIASE. Si el área requiere citas, aparecerá como destino operativo para canalizar estudiantes, siempre que tenga responsables y horarios activos.
                        </p>
                        <form method="POST" action="{{ route('desarrollo_academico.areas_atencion.area.guardar') }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="id_periodo" value="{{ $periodoSeleccionado }}">

                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <div class="tw:mb-4">
                                        <label>Nombre del área</label>
                                        <input type="text" name="nombre" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" maxlength="150" placeholder="Ej. Trabajo Social" required>
                                    </div>
                                </div>
                                <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                    <div class="tw:mb-4">
                                        <label>Descripción</label>
                                        <input type="text" name="descripcion" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" maxlength="500" placeholder="Descripción breve del área">
                                    </div>
                                </div>
                                <div class="tw:w-full tw:lg:w-2/12 tw:px-2">
                                    <div class="tw:mb-4">
                                        <label>Orden</label>
                                        <input type="number" name="orden" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" value="90" min="1" max="999">
                                    </div>
                                </div>
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>Configuración</label>
                                    <div class="area-opciones">
                                        <label><input type="checkbox" name="requiere_citas" value="1" checked> Requiere citas</label><br>
                                        <label><input type="checkbox" name="requiere_actividades" value="1"> Maneja actividades</label><br>
                                        <label><input type="checkbox" name="maneja_datos_sensibles" value="1"> Datos sensibles</label>
                                    </div>
                                </div>
                            </div>

                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800" style="margin-bottom: 10px">
                                <strong>Nota:</strong> Pedagogía general se conserva como área coordinadora. Para atención directa utiliza Pedagogía para estudiantes u otra área operativa.
                            </div>

                            <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
                                <span class="fa fa-plus"></span>
                                Guardar área de atención
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @foreach($areas as $area)
                <?php
                $listaResponsables = isset($responsables[$area->id_area_atencion]) ? $responsables[$area->id_area_atencion] : array();
                $totalResponsables = isset($conteoResponsables[$area->id_area_atencion]) ? $conteoResponsables[$area->id_area_atencion] : 0;
                $requiereCitasArea = isset($area->requiere_citas) && (int)$area->requiere_citas === 1;
                $requiereActividadesArea = isset($area->requiere_actividades) && (int)$area->requiere_actividades === 1;
                $manejaDatosSensiblesArea = isset($area->maneja_datos_sensibles) && (int)$area->maneja_datos_sensibles === 1;
                $nombreAreaNormalizadoTmp = strtolower(trim(strtr($area->nombre, array(
                    'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
                    'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
                    'Ñ' => 'n', 'ñ' => 'n'
                ))));
                $esPedagogiaGeneralArea = $nombreAreaNormalizadoTmp === 'pedagogia';
                ?>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <div class="panel-area-atencion tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" id="area-{{ $area->id_area_atencion }}" data-area-id="{{ $area->id_area_atencion }}">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4 tw:text-center">
                            <button type="button" class="area-encabezado" aria-expanded="{{ (int)$areaAbierta === (int)$area->id_area_atencion ? 'true' : 'false' }}" aria-controls="contenido-area-{{ $area->id_area_atencion }}">
                                {{ mb_strtoupper($nombreAreaVisual($area->nombre), 'UTF-8') }}
                                <span class="badge-responsables tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-sm tw:font-medium">{{ $totalResponsables }} responsable(s)</span>
                                @if($esPedagogiaGeneralArea)
                                    <span class="area-badge tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-brand-50 tw:text-brand-500">Coordinadora general</span>
                                @elseif($requiereCitasArea)
                                    <span class="area-badge tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-green-50 tw:dark:bg-green-500/15 tw:text-green-700 tw:dark:text-green-400">Operativa para citas</span>
                                @else
                                    <span class="area-badge tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-gray-100 tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300">Sin citas</span>
                                @endif
                                @if($requiereActividadesArea)
                                    <span class="area-badge tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-600">Actividades</span>
                                @endif
                                @if($manejaDatosSensiblesArea)
                                    <span class="area-badge tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-600 tw:dark:text-red-400">Datos sensibles</span>
                                @endif
                                <span class="indicador-area" aria-hidden="true">{{ (int)$areaAbierta === (int)$area->id_area_atencion ? '−' : '+' }}</span>
                            </button>
                        </div>
                        <div class="cuerpo-area tw:p-5 tw:sm:p-6" id="contenido-area-{{ $area->id_area_atencion }}" style="{{ (int)$areaAbierta === (int)$area->id_area_atencion ? '' : 'display:none;' }}">
                            @if(isset($area->descripcion) && trim($area->descripcion) != '')
                                <div class="area-descripcion">{{ $area->descripcion }}</div>
                                <hr style="margin: 10px 0 15px 0">
                            @endif
                            @if(!$esPedagogiaGeneralArea)
                                <form method="POST" action="{{ route('desarrollo_academico.areas_atencion.area.desactivar', $area->id_area_atencion) }}" class="tw:text-right" style="margin-bottom: 10px">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="id_periodo" value="{{ $periodoSeleccionado }}">
                                    <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:gap-1 tw:px-2 tw:py-1 tw:text-xs tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700" onclick="return TNotify.confirmAction(event, this, '¿Deseas desactivar esta área? Se desactivarán sus responsables y horarios activos, pero se conserva el historial.')">
                                        Desactivar área
                                    </button>
                                </form>
                            @endif
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:lg:w-5/12 tw:px-2">
                                    <h4>Agregar responsable del área</h4>
                                    <p class="tw:text-gray-500 tw:dark:text-gray-400">
                                        Puedes registrar más de una persona responsable para esta área durante el mismo periodo.
                                    </p>

                                    <form method="POST" action="{{ route('desarrollo_academico.areas_atencion.responsable.guardar') }}" class="form-responsable" style="margin-bottom: 18px">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="id_periodo" value="{{ $periodoSeleccionado }}">
                                        <input type="hidden" name="id_area_atencion" value="{{ $area->id_area_atencion }}">
                                        <input type="hidden" name="id_personal" class="id_personal_seleccionado" value="">

                                        <div class="tw:mb-4" style="position: relative">
                                            <label>Buscar personal</label>
                                            <input type="text" class="buscar-personal tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" placeholder="Nombre, correo, RFC o clave" autocomplete="off">
                                            <div class="resultado-personal"></div>
                                            <p class="personal-seleccionado tw:mt-1 tw:block tw:text-xs tw:text-gray-500 tw:dark:text-gray-400">Selecciona una persona de la lista.</p>
                                        </div>

                                        <div class="tw:mb-4">
                                            <label>Rol</label>
                                            <select name="rol_area" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                                                <option value="responsable">Responsable</option>
                                                <option value="apoyo">Apoyo</option>
                                            </select>
                                        </div>

                                        <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
                                            <span class="fa fa-plus"></span>
                                            Agregar responsable
                                        </button>
                                    </form>

                                    <h4>Responsables activos</h4>

                                    @forelse($listaResponsables as $responsable)
                                        <div class="responsable-card {{ $responsable->rol_area == 'responsable' ? 'responsable-principal' : 'responsable-apoyo' }}">
                                            <strong>{{ $responsable->nombre }}</strong><br>
                                            <span class="tw:text-gray-500 tw:dark:text-gray-400">
                                            Clave: {{ $responsable->clave ? $responsable->clave : 'S/D' }}<br>
                                            Correo: {{ $responsable->correo ? $responsable->correo : 'S/D' }}<br>
                                            Rol: {{ ucfirst($responsable->rol_area) }}
                                        </span>
                                            <form method="POST" action="{{ route('desarrollo_academico.areas_atencion.responsable.desactivar', $responsable->id_area_responsable_periodo) }}" style="margin-top: 8px">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="id_periodo" value="{{ $periodoSeleccionado }}">
                                                <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:gap-1 tw:px-2 tw:py-1 tw:text-xs tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700" onclick="return TNotify.confirmAction(event, this, '¿Deseas desactivar este responsable? También se desactivarán sus horarios activos.')">
                                                    Desactivar responsable
                                                </button>
                                            </form>
                                        </div>
                                    @empty
                                        <p class="sin-responsable">No hay responsables asignados para este periodo.</p>
                                    @endforelse
                                </div>

                                <div class="tw:w-full tw:lg:w-7/12 tw:px-2">
                                    @if(!$requiereCitasArea)
                                        <h4>Horario de atención</h4>
                                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800">
                                            Esta área no requiere citas ni horarios operativos.
                                            @if($esPedagogiaGeneralArea)
                                                Pedagogía general conserva su función de coordinación, búsqueda, canalización, seguimiento y cierre de casos.
                                            @else
                                                Puedes usarla para registro administrativo, pero no aparecerá como destino de cita en PIASE hasta activar "Requiere citas" desde el alta/actualización del área.
                                            @endif
                                        </div>
                                    @else
                                        <h4>Horario de atención a estudiantes por responsable</h4>

                                        @forelse($listaResponsables as $responsableHorario)
                                                <?php
                                                $listaHorarios = isset($horarios[$responsableHorario->id_area_responsable_periodo])
                                                    ? $horarios[$responsableHorario->id_area_responsable_periodo]
                                                    : array();
                                                ?>

                                            <div class="bloque-horarios-responsable">
                                                <div class="titulo-responsable-horario">
                                                    {{ $responsableHorario->nombre }}
                                                    <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-600">{{ ucfirst($responsableHorario->rol_area) }}</span>
                                                </div>

                                                <form method="POST" action="{{ route('desarrollo_academico.areas_atencion.horario.guardar') }}" class="tw:flex tw:flex-wrap tw:items-center tw:gap-3" style="margin-bottom: 12px">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="id_periodo" value="{{ $periodoSeleccionado }}">
                                                    <input type="hidden" name="id_area_responsable_periodo" value="{{ $responsableHorario->id_area_responsable_periodo }}">

                                                    <div class="tw:mb-4">
                                                        <label>Día</label>
                                                        <select name="dia_semana" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                                            @foreach($diasSemana as $numDia => $nombreDia)
                                                                <option value="{{ $numDia }}">{{ $nombreDia }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="tw:mb-4">
                                                        <label>Inicio</label>
                                                        <select name="hora_inicio" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                                            <option value="">Inicio</option>
                                                            @foreach($horasInicio as $horaInicioOpcion)
                                                                <option value="{{ $horaInicioOpcion }}">{{ $horaInicioOpcion }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="tw:mb-4">
                                                        <label>Fin</label>
                                                        <select name="hora_fin" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                                            <option value="">Fin</option>
                                                            @foreach($horasFin as $horaFinOpcion)
                                                                <option value="{{ $horaFinOpcion }}">{{ $horaFinOpcion }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="tw:mb-4" style="margin-top: 8px">
                                                        <label>Lugar</label>
                                                        <input type="text" name="lugar" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" maxlength="150" placeholder="Cubículo, oficina, aula...">
                                                    </div>

                                                    <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" style="margin-top: 8px">
                                                        <span class="fa fa-plus"></span>
                                                        Agregar horario
                                                    </button>
                                                </form>

                                                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tabla-horarios tw-tabla tw-tabla-bordes tw-tabla-rayas">
                                                    <thead>
                                                    <tr>
                                                        <th>Día</th>
                                                        <th>Inicio</th>
                                                        <th>Fin</th>
                                                        <th>Lugar</th>
                                                        <th>Regla</th>
                                                        <th>Acción</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @forelse($listaHorarios as $horario)
                                                        <tr>
                                                            <td>{{ isset($diasSemana[$horario->dia_semana]) ? $diasSemana[$horario->dia_semana] : $horario->dia_semana }}</td>
                                                            <td>{{ substr($horario->hora_inicio, 0, 5) }}</td>
                                                            <td>{{ substr($horario->hora_fin, 0, 5) }}</td>
                                                            <td>{{ $horario->lugar ? $horario->lugar : 'S/D' }}</td>
                                                            <td>1 estudiante por horario y fecha</td>
                                                            <td class="tw:text-center">
                                                                <form method="POST" action="{{ route('desarrollo_academico.areas_atencion.horario.desactivar', $horario->id_area_responsable_horario) }}">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="id_periodo" value="{{ $periodoSeleccionado }}">
                                                                    <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:gap-1 tw:px-2 tw:py-1 tw:text-xs tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700" onclick="return TNotify.confirmAction(event, this, '¿Deseas desactivar este horario?')">
                                                                        Desactivar
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="tw:text-center tw:text-gray-500 tw:dark:text-gray-400">Sin horarios registrados para este responsable.</td>
                                                        </tr>
                                                    @endforelse
                                                    </tbody>
                                                </table>
</div>
                                            </div>
                                        @empty
                                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800">
                                                Primero asigna al menos un responsable para capturar horarios.
                                            </div>
                                        @endforelse
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        $(document).ready(function () {
            $('.area-encabezado').on('click', function () {
                var boton = $(this);
                var panel = boton.closest('.panel-area-atencion');
                var cuerpo = panel.find('.cuerpo-area').first();
                var abrir = !cuerpo.is(':visible');
                $('.panel-area-atencion .cuerpo-area').not(cuerpo).hide();
                $('.area-encabezado').attr('aria-expanded', 'false').find('.indicador-area').text('+');
                cuerpo.toggle(abrir);
                boton.attr('aria-expanded', abrir ? 'true' : 'false');
                boton.find('.indicador-area').text(abrir ? '−' : '+');
            });
            $('.panel-area-atencion form').on('submit', function () {
                var form = $(this);
                var areaId = form.closest('.panel-area-atencion').attr('data-area-id');
                var campo = form.find('input[name="area_abierta"]');
                if (!campo.length) {
                    campo = $('<input>', { type: 'hidden', name: 'area_abierta' }).appendTo(form);
                }
                campo.val(areaId);
            });
            var areaRestaurada = $('.area-encabezado[aria-expanded="true"]');
            if (areaRestaurada.length) {
                var panelRestaurado = areaRestaurada.closest('.panel-area-atencion');
                if (panelRestaurado.length && panelRestaurado.offset()) {
                    $('html, body').scrollTop(Math.max(0, panelRestaurado.offset().top - 20));
                }
            }
            $('.buscar-personal').on('keyup', function () {
                var input = $(this);
                var term = input.val();
                var form = input.closest('form');
                var contenedor = form.find('.resultado-personal');

                form.find('.id_personal_seleccionado').val('');
                form.find('.personal-seleccionado').text('Selecciona una persona de la lista.');

                if (term.length < 2) {
                    contenedor.hide().html('');
                    return;
                }

                $.get('{{ route('desarrollo_academico.areas_atencion.personal.buscar') }}', {term: term}, function (response) {
                    var html = '';

                    if (!response.items || response.items.length === 0) {
                        html = '<a href="#" class="text-muted">Sin resultados</a>';
                    } else {
                        $.each(response.items, function (i, item) {
                            var correo = item.correo ? item.correo : 'Sin correo';
                            var clave = item.clave ? item.clave : 'S/C';
                            var rfc = item.rfc ? item.rfc : 'S/RFC';
                            html += '<a href="#" class="seleccionar-personal" ' +
                                'data-id="' + item.id_personal + '" ' +
                                'data-nombre="' + item.nombre + '" ' +
                                'data-correo="' + correo + '" ' +
                                'data-clave="' + clave + '" ' +
                                'data-rfc="' + rfc + '">' +
                                '<strong>' + item.nombre + '</strong><br>' +
                                '<small>Clave: ' + clave + ' | RFC: ' + rfc + ' | Correo: ' + correo + '</small>' +
                                '</a>';
                        });
                    }

                    contenedor.html(html).show();
                });
            });

            $(document).on('click', '.seleccionar-personal', function (e) {
                e.preventDefault();
                var item = $(this);
                var form = item.closest('form');

                form.find('.id_personal_seleccionado').val(item.data('id'));
                form.find('.buscar-personal').val(item.data('nombre'));
                form.find('.personal-seleccionado').html(
                    '<strong>Seleccionado:</strong> ' + item.data('nombre') +
                    '<br><span class="text-muted">Clave: ' + item.data('clave') + ' | RFC: ' + item.data('rfc') + ' | Correo: ' + item.data('correo') + '</span>'
                );
                form.find('.resultado-personal').hide().html('');
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('.form-responsable').length) {
                    $('.resultado-personal').hide();
                }
            });
        });
    </script>
</div>
@endsection
