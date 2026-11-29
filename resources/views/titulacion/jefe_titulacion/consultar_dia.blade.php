@extends('layouts.panel')
@section('title', 'Titulación')

@include('partials.panel.recursos_app', ['datepicker' => true])
@section('content')
<div class="tw-pantalla">

<style>
    /* =========================================
TÍTULO PRINCIPAL
========================================= */

    .titulo-principal {
        margin-bottom: 25px;
    }

    .titulo-principal .panel-heading {
        background: #d9edf7;
        color: #095b9f;
        border-color: #d9edf7;
    }

    .titulo-principal h3 {
        margin: 5px 0;
        font-weight: bold;
    }

    /* =========================================
CONSULTA DE FECHA
========================================= */

    .panel-consulta {
        border-radius: 6px;
    }

    .panel-consulta .panel-heading {
        background: #2ab27b ;
        border-bottom: 1px solid #ddd;
    }

    .fecha-titulo {
        font-size: 13px;
        font-weight: bold;
        color: #fafafa;
    }

    /* =========================================
FECHA DE TITULACIÓN
========================================= */

    .titulo-fecha {
        text-align: center;
        margin: 25px 0;
        padding: 20px;
        color: #095b9f;
        font-size: 24px;
        font-weight: normal;
        border-radius: 6px;
    }

    .titulo-fecha strong {
        font-weight: bold;
    }

    /* =========================================
SALA DE AUDITORIO - AZUL
========================================= */

    .sala-auditorio {
        background: #095b9f;
        color: #fff;
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        padding: 12px 10px;
        border-radius: 4px 4px 0 0;
        margin: 0;
    }

    .horario-auditorio .panel-heading {
        background: #337ab7;
        color: #fff;
        font-weight: bold;
        text-align: center;
        font-size: 17px;
    }

    .registro-auditorio {
        border-left: 4px solid #337ab7;
    }

    /* =========================================
SALA DE VINCULACIÓN - VERDE
========================================= */

    .sala-vinculacion {
        background: #198754;
        color: #fff;
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        padding: 12px 10px;
        border-radius: 4px 4px 0 0;
        margin: 0;
    }

    .horario-vinculacion .panel-heading {
        background: #28a745;
        color: #fff;
        font-weight: bold;
        text-align: center;
        font-size: 17px;
    }

    .registro-vinculacion {
        border-left: 4px solid #28a745;
    }

    /* =========================================
HORARIOS
========================================= */

    .horario-panel {
        margin-bottom: 20px;
    }

    /* =========================================
REGISTROS
========================================= */

    .registro .panel-body {
        padding: 15px;
    }

    .registro .numero-cuenta {
        color: #095b9f;
        font-size: 18px;
        font-weight: bold;
        margin-top: 0;
    }

    .registro .nombre-estudiante {
        font-size: 16px;
        font-weight: bold;
        color: #333;
    }

    .registro .carrera {
        color: #666;
        margin-bottom: 12px;
    }

    .jurado {
        margin: 4px 0;
    }

    .jurado strong {
        color: #333;
    }

    /* =========================================
BOTÓN MODIFICAR
========================================= */

    .btn-modificar {
        margin-top: 12px;
    }

    /* =========================================
SIN REGISTRO
========================================= */

    .sin-registro {
        text-align: center;
        color: #999;
        padding: 18px;
        background: #fafafa;
        border: 1px dashed #ddd;
    }

    /* =========================================
MODAL
========================================= */

    .modal-header {
        background: #337ab7;
        color: #fff;
    }

    .modal-header .close {
        color: #fff;
        opacity: .9;
    }

    .modal-footer .btn {
        margin-left: 5px;
    }

    /* =========================================
ESTADOS DE HORARIOS
========================================= */

    .leyenda-horarios {
        margin-bottom: 10px;
    }

    .leyenda-horarios .label {
        display: inline-block;
        margin-right: 5px;
        font-size: 12px;
    }

    .horario-disponible {
        color: #198754;
        font-weight: bold;
    }

    .horario-ocupado {
        color: #d9534f;
        font-weight: bold;
    }

    .horario-actual {
        color: #337ab7;
        font-weight: bold;
    }

    /* =========================================
RESPONSIVE
========================================= */

    @media (max-width: 767px) {

        .sala-auditorio,
        .sala-vinculacion {
            font-size: 17px;
        }

        .titulo-fecha {
            font-size: 22px;
            padding: 18px;
        }

    }
</style>
<main class="tw:w-full">
    {{-- =========================================
     TÍTULO PRINCIPAL
========================================== --}}

    <div class="titulo-principal tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
            <x-panel.encabezado titulo="TITULACIONES AUTORIZADAS" :migas="['Titulación' => null]" />
        </div>
    </div>

    {{-- =========================================
     CONSULTA DE FECHA
========================================== --}}

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[33.3333%] tw:px-2">
            <div class="panel-consulta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4 tw:text-center">
                    <span class="fecha-titulo">Selecciona la fecha del día a consultar</span>
                </div>

                <div class="tw:p-5 tw:sm:p-6">
                    <div class="tw:mb-4">
                        <div class="date tw:flex tw:w-full tw:items-stretch" id="fecha_dia" data-date-format="dd/mm/yyyy">
                            @if($estado_consulta_dia == 0)
                            <input type="text" id="fecha_dia1" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" autocomplete="off" required>
                            @else
                            <input type="text" id="fecha_dia2" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" value="{{ $fecha_dia }}"
                                autocomplete="off" required>
                            @endif
                            <span class="tw:inline-flex tw:items-center tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-3 tw:text-sm tw:text-gray-600 tw:dark:text-gray-400">
                                <span class="fa fa-calendar"></span>
                            </span>
                        </div>
                    </div>
                    @if($estado_consulta_dia == 0)
                    <button type="button" id="ver_consulta_fecha" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:flex tw:w-full tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
                        <span class="fa fa-search"></span>
                        Consultar
                    </button>
                    @else
                    <button type="button" id="ver_consulta_fecha2" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:flex tw:w-full tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
                        <span class="fa fa-search"></span>
                        Consultar otra fecha
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($estado_consulta_dia == 1)

    {{-- =========================================
         MENSAJE SUCCESS
    ========================================== --}}

    @if(session('success'))

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">

            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-green-200 tw:bg-green-50 tw:dark:bg-green-500/15 tw:text-green-800 tw:dark:text-green-300 tw:relative tw:pr-10 tw:text-center">

                <button type="button" class="tw:text-2xl tw:leading-none tw:text-gray-400 tw:hover:text-gray-700" data-dismiss="alert">

                    &times;

                </button>

                <span class="fa fa-check"></span>

                {{ session('success') }}

            </div>

        </div>

    </div>

    @endif

    {{-- =========================================
         MENSAJE ERROR
    ========================================== --}}

    @if(session('error'))

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">

            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700 tw:relative tw:pr-10 tw:text-center">

                <button type="button" class="tw:text-2xl tw:leading-none tw:text-gray-400 tw:hover:text-gray-700" data-dismiss="alert">

                    &times;

                </button>

                <span class="fa fa-exclamation-triangle"></span>

                {{ session('error') }}

            </div>

        </div>

    </div>

    @endif

    {{-- =========================================
         FECHA DE TITULACIÓN
    ========================================== --}}

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">

            <div class="titulo-fecha tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800">

                <span class="fa fa-calendar"></span>

                <strong>Día de Titulación:</strong>

                {{ $fecha_dia }}

            </div>

        </div>

    </div>

    {{-- =========================================
         SALAS
    ========================================== --}}

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        {{-- =====================================
             SALA 1 - AUDITORIO
        ====================================== --}}

        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">

            <div class="sala-auditorio">

                <span class="fa fa-home"></span>

                SALA DE AUDITORIO

            </div>

            @foreach($horas as $hora)

            <div class="horario-panel horario-auditorio tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                    <span class="fa fa-clock-o"></span>

                    {{ $hora->horario_dia }}

                    @if(isset($hora->hora))

                    - {{ $hora->hora }}

                    @endif

                </div>

                <div class="tw:p-5 tw:sm:p-6">

                    @php

                    $registrosSala1 = collect($sala1)->where(
                    'id_horarios_dias',
                    $hora->id_horarios_dias
                    );

                    @endphp

                    @if($registrosSala1->count() > 0)

                    @foreach($registrosSala1 as $index => $alumno)

                    <div class="registro registro-auditorio tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

                        <div class="tw:p-5 tw:sm:p-6">

                            <h4 class="numero-cuenta">

                                NO. CUENTA:
                                {{ $alumno['no_cuenta'] }}

                            </h4>

                            <div class="nombre-estudiante">

                                {{ $alumno['nombre_al'] }}
                                {{ $alumno['apaterno'] }}
                                {{ $alumno['amaterno'] }}

                            </div>

                            <div class="carrera">

                                <strong>Carrera:</strong>
                                {{ $alumno['carrera'] }}

                            </div>

                            <hr>

                            <div class="jurado">

                                <strong>Presidente:</strong>
                                {{ $alumno['presidente'] }}

                            </div>

                            <div class="jurado">

                                <strong>Secretario:</strong>
                                {{ $alumno['secretario'] }}

                            </div>

                            <div class="jurado">

                                <strong>Vocal:</strong>
                                {{ $alumno['vocal'] }}

                            </div>

                            <div class="jurado">

                                <strong>Suplente:</strong>
                                {{ $alumno['suplente'] }}

                            </div>

                            <button type="button" class="btn-modificar tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm" data-toggle="modal"
                                data-target="#modalEditar{{ $alumno['id_fecha_jurado_alumn'] }}">

                                <span class="fa fa-cog"></span>

                                Modificar Registro

                            </button>

                        </div>

                    </div>

                    {{-- =====================================
                                     MODAL SALA 1
                                ====================================== --}}

                    <x-panel.modal id="modalEditar{{ $alumno['id_fecha_jurado_alumn'] }}" tamano="md" sin-relleno clase-cerrar="close">

                                <div class="tw:px-6 tw:pt-6 tw:pr-14">

                                    

                                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">

                                        <span class="fa fa-cog"></span>

                                        Modificar Registro

                                    </h4>

                                </div>

                                <form action="{{ route('guardar_editar_registro_calendario') }}" method="POST">

                                    @csrf

                                    <input type="hidden" name="id_fecha_jurado_alumn"
                                        value="{{ $alumno['id_fecha_jurado_alumn'] }}">

                                    <div class="tw-modal-cuerpo">

                                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800">

                                            <strong>

                                                {{ $alumno['nombre_al'] }}
                                                {{ $alumno['apaterno'] }}
                                                {{ $alumno['amaterno'] }}

                                            </strong>

                                        </div>

                                        {{-- FECHA --}}

                                        <div class="tw:mb-4">

                                            <label>
                                                Fecha de Titulación
                                            </label>

                                            <input type="date" name="fecha_titulacion" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"
                                                value="{{ \Carbon\Carbon::createFromFormat('d-m-Y', $alumno['fecha_titulacion'])->format('Y-m-d') }}"
                                                required>

                                        </div>

                                        {{-- SALA --}}

                                        <div class="tw:mb-4">

                                            <label>
                                                Sala
                                            </label>

                                            <select name="id_sala" class="select-sala tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"
                                                data-alumno="{{ $alumno['id_fecha_jurado_alumn'] }}" required>

                                                <option value="1" {{ $alumno['id_sala'] == 1 ? 'selected' : '' }}>

                                                    Sala de Auditorio

                                                </option>

                                                <option value="2" {{ $alumno['id_sala'] == 2 ? 'selected' : '' }}>

                                                    Sala de Vinculación

                                                </option>

                                            </select>

                                        </div>

                                        {{-- HORARIO --}}

                                        <div class="tw:mb-4">

                                            <label>
                                                Horario
                                            </label>

                                            <div class="leyenda-horarios">

                                                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-green-50 tw:dark:bg-green-500/15 tw:text-green-700 tw:dark:text-green-400">
                                                    <span class="fa fa-check"></span>
                                                    Disponible
                                                </span>

                                                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-600 tw:dark:text-red-400">
                                                    <span class="fa fa-times"></span>
                                                    Ocupado
                                                </span>

                                                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-brand-50 tw:text-brand-500">
                                                    <span class="fa fa-clock-o"></span>
                                                    Actual
                                                </span>

                                            </div>

                                            <select name="id_horarios_dias" class="select-horario tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"
                                                data-sala="{{ $alumno['id_sala'] }}" required>

                                                @foreach($horas as $horaModal)

                                                @php

                                                $idHorarioSala =
                                                $horaModal->id_horarios_dias . '-' . $alumno['id_sala'];

                                                $ocupado = in_array(
                                                $idHorarioSala,
                                                $horarios_ocupados
                                                );

                                                $esActual =
                                                $alumno['id_horarios_dias'] ==
                                                $horaModal->id_horarios_dias;

                                                @endphp

                                                <option value="{{ $horaModal->id_horarios_dias }}"
                                                    data-sala="{{ $alumno['id_sala'] }}"
                                                    data-ocupado="{{ $ocupado ? '1' : '0' }}"
                                                    {{ $esActual ? 'selected' : '' }}
                                                    {{ $ocupado && !$esActual ? 'disabled' : '' }}>

                                                    {{ $horaModal->horario_dia }}

                                                    @if(isset($horaModal->hora))

                                                    - {{ $horaModal->hora }}

                                                    @endif

                                                    @if($esActual)

                                                    — ACTUAL

                                                    @elseif($ocupado)

                                                    — OCUPADO

                                                    @else

                                                    — DISPONIBLE

                                                    @endif

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>

                                    </div>

                                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">

                                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">

                                            Cancelar

                                        </button>

                                        <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">

                                            <span class="fa fa-floppy-o"></span>

                                            Guardar cambios

                                        </button>

                                    </div>

                                </form>

                            

                        

                    </x-panel.modal>

                    @endforeach

                    @else

                    <div class="sin-registro">

                        <span class="fa fa-calendar"></span>

                        Sin titulación programada

                    </div>

                    @endif

                </div>

            </div>

            @endforeach

        </div>

        {{-- =====================================
             SALA 2 - VINCULACIÓN
        ====================================== --}}

        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">

            <div class="sala-vinculacion">

                <span class="fa fa-home"></span>

                SALA DE VINCULACIÓN

            </div>

            @foreach($horas as $hora)

            <div class="horario-panel horario-vinculacion tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                    <span class="fa fa-clock-o"></span>

                    {{ $hora->horario_dia }}

                    @if(isset($hora->hora))

                    - {{ $hora->hora }}

                    @endif

                </div>

                <div class="tw:p-5 tw:sm:p-6">

                    @php

                    $registrosSala2 = collect($sala2)->where(
                    'id_horarios_dias',
                    $hora->id_horarios_dias
                    );

                    @endphp

                    @if($registrosSala2->count() > 0)

                    @foreach($registrosSala2 as $index => $alumno)

                    <div class="registro registro-vinculacion tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

                        <div class="tw:p-5 tw:sm:p-6">

                            <h4 class="numero-cuenta">

                                NO. CUENTA:
                                {{ $alumno['no_cuenta'] }}

                            </h4>

                            <div class="nombre-estudiante">

                                {{ $alumno['nombre_al'] }}
                                {{ $alumno['apaterno'] }}
                                {{ $alumno['amaterno'] }}

                            </div>

                            <div class="carrera">

                                <strong>Carrera:</strong>
                                {{ $alumno['carrera'] }}

                            </div>

                            <hr>

                            <div class="jurado">

                                <strong>Presidente:</strong>
                                {{ $alumno['presidente'] }}

                            </div>

                            <div class="jurado">

                                <strong>Secretario:</strong>
                                {{ $alumno['secretario'] }}

                            </div>

                            <div class="jurado">

                                <strong>Vocal:</strong>
                                {{ $alumno['vocal'] }}

                            </div>

                            <div class="jurado">

                                <strong>Suplente:</strong>
                                {{ $alumno['suplente'] }}

                            </div>

                            <button type="button" class="btn-modificar tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm" data-toggle="modal"
                                data-target="#modalEditar{{ $alumno['id_fecha_jurado_alumn'] }}">

                                <span class="fa fa-cog"></span>

                                Modificar Registro

                            </button>

                        </div>

                    </div>

                    {{-- =====================================
                                     MODAL SALA 2
                                ====================================== --}}

                    <x-panel.modal id="modalEditar{{ $alumno['id_fecha_jurado_alumn'] }}" tamano="md" sin-relleno clase-cerrar="close">

                                <div class="tw:px-6 tw:pt-6 tw:pr-14">

                                    

                                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">

                                        <span class="fa fa-cog"></span>

                                        Modificar Registro

                                    </h4>

                                </div>

                                <form action="{{ route('guardar_editar_registro_calendario') }}" method="POST">

                                    @csrf

                                    <input type="hidden" name="id_fecha_jurado_alumn"
                                        value="{{ $alumno['id_fecha_jurado_alumn'] }}">

                                    <div class="tw-modal-cuerpo">

                                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800">

                                            <strong>

                                                {{ $alumno['nombre_al'] }}
                                                {{ $alumno['apaterno'] }}
                                                {{ $alumno['amaterno'] }}

                                            </strong>

                                        </div>

                                        {{-- FECHA --}}

                                        <div class="tw:mb-4">

                                            <label>
                                                Fecha de Titulación
                                            </label>

                                            <input type="date" name="fecha_titulacion" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"
                                                value="{{ \Carbon\Carbon::createFromFormat('d-m-Y', $alumno['fecha_titulacion'])->format('Y-m-d') }}"
                                                required>

                                        </div>

                                        {{-- SALA --}}

                                        <div class="tw:mb-4">

                                            <label>
                                                Sala
                                            </label>

                                            <select name="id_sala" class="select-sala tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"
                                                data-alumno="{{ $alumno['id_fecha_jurado_alumn'] }}" required>

                                                <option value="1" {{ $alumno['id_sala'] == 1 ? 'selected' : '' }}>

                                                    Sala de Auditorio

                                                </option>

                                                <option value="2" {{ $alumno['id_sala'] == 2 ? 'selected' : '' }}>

                                                    Sala de Vinculación

                                                </option>

                                            </select>

                                        </div>

                                        {{-- HORARIO --}}

                                        <div class="tw:mb-4">

                                            <label>
                                                Horario
                                            </label>

                                            <div class="leyenda-horarios">

                                                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-green-50 tw:dark:bg-green-500/15 tw:text-green-700 tw:dark:text-green-400">
                                                    <span class="fa fa-check"></span>
                                                    Disponible
                                                </span>

                                                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-600 tw:dark:text-red-400">
                                                    <span class="fa fa-times"></span>
                                                    Ocupado
                                                </span>

                                                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium tw:bg-brand-50 tw:text-brand-500">
                                                    <span class="fa fa-clock-o"></span>
                                                    Actual
                                                </span>

                                            </div>

                                            <select name="id_horarios_dias" class="select-horario tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"
                                                data-sala="{{ $alumno['id_sala'] }}" required>

                                                @foreach($horas as $horaModal)

                                                @php

                                                $idHorarioSala =
                                                $horaModal->id_horarios_dias . '-' . $alumno['id_sala'];

                                                $ocupado = in_array(
                                                $idHorarioSala,
                                                $horarios_ocupados
                                                );

                                                $esActual =
                                                $alumno['id_horarios_dias'] ==
                                                $horaModal->id_horarios_dias;

                                                @endphp

                                                <option value="{{ $horaModal->id_horarios_dias }}"
                                                    data-sala="{{ $alumno['id_sala'] }}"
                                                    data-ocupado="{{ $ocupado ? '1' : '0' }}"
                                                    {{ $esActual ? 'selected' : '' }}
                                                    {{ $ocupado && !$esActual ? 'disabled' : '' }}>

                                                    {{ $horaModal->horario_dia }}

                                                    @if(isset($horaModal->hora))

                                                    - {{ $horaModal->hora }}

                                                    @endif

                                                    @if($esActual)

                                                    — ACTUAL

                                                    @elseif($ocupado)

                                                    — OCUPADO

                                                    @else

                                                    — DISPONIBLE

                                                    @endif

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>

                                    </div>

                                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">

                                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">

                                            Cancelar

                                        </button>

                                        <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">

                                            <span class="fa fa-floppy-o"></span>

                                            Guardar cambios

                                        </button>

                                    </div>

                                </form>

                            

                        

                    </x-panel.modal>

                    @endforeach

                    @else

                    <div class="sin-registro">

                        <span class="fa fa-calendar"></span>

                        Sin titulación programada

                    </div>

                    @endif

                </div>

            </div>

            @endforeach

        </div>

    </div>

    @endif

</main>
<script type="text/javascript">
    $(document).ready(function() {
        /* =========================================
           DATEPICKER
        ========================================== */
        $('#fecha_dia').datepicker({
            daysOfWeekDisabled: [0, 6],
            autoclose: true,
            language: 'es',
            todayHighlight: true
        });
        /* =========================================
           CONSULTAR FECHA
        ========================================== */
        $('#ver_consulta_fecha').click(function() {
            var fecha_dia = $('#fecha_dia1').val();
            if (!fecha_dia) {
                TNotify.alert('Selecciona una fecha.');
                return;
            }
            fecha_dia = fecha_dia.split('/').reverse().join('-');
            window.location.href =
                '/titulacion/consultar_fecha_dia_titulacion_autorizadas/' + fecha_dia;
        });
        /* =========================================
           CONSULTAR OTRA FECHA
        ========================================== */
        $('#ver_consulta_fecha2').click(function() {
            var fecha_dia = $('#fecha_dia2').val();
            if (!fecha_dia) {
                TNotify.alert('Selecciona una fecha.');
                return;
            }
            fecha_dia = fecha_dia.split('/').reverse().join('-');
            window.location.href =
                '/titulacion/consultar_fecha_dia_titulacion_autorizadas/' + fecha_dia;
        });
        /* =========================================
           CAMBIO DE SALA
        ========================================== */
        $('.select-sala').change(function() {
            var salaSeleccionada = $(this).val();
            var modal = $(this).closest('.modal');
            var selectHorario = modal.find('.select-horario');
            var horarioActual = selectHorario.val();
            selectHorario.find('option').each(function() {
                var option = $(this);
                var salaOption = option.attr('data-sala');
                var ocupado = option.attr('data-ocupado') === '1';
                var horarioOption = option.val();
                if (salaOption == salaSeleccionada) {
                    option.show();
                    if (ocupado && horarioOption != horarioActual) {
                        option.prop('disabled', true);
                    } else {
                        option.prop('disabled', false);
                    }
                } else {
                    option.hide();
                    option.prop('disabled', true);
                }
            });
            /*
             * Si el horario actual no pertenece a la nueva sala,
             * seleccionamos el primer horario disponible.
             */
            var horarioDisponible = selectHorario.find(
                'option[data-sala="' + salaSeleccionada + '"]:not(:disabled)'
            ).first();
            if (horarioDisponible.length > 0) {
                selectHorario.val(horarioDisponible.val());
            }
        });
        /* =========================================
           INICIALIZAR HORARIOS DE CADA MODAL
        ========================================== */
        $('.select-sala').each(function() {
            var selectSala = $(this);
            var salaSeleccionada = selectSala.val();
            var modal = selectSala.closest('.modal');
            var selectHorario = modal.find('.select-horario');
            var horarioActual = selectHorario.val();
            selectHorario.find('option').each(function() {
                var option = $(this);
                var salaOption = option.attr('data-sala');
                var ocupado = option.attr('data-ocupado') === '1';
                var horarioOption = option.val();
                if (salaOption == salaSeleccionada) {
                    option.show();
                    if (ocupado && horarioOption != horarioActual) {
                        option.prop('disabled', true);
                    } else {
                        option.prop('disabled', false);
                    }
                } else {
                    option.hide();
                    option.prop('disabled', true);
                }
            });
        });
    });
</script>
</div>
@endsection