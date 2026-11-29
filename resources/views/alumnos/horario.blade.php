@extends('layouts.panel')
@section('title', 'Mi horario')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
<main class="tw:w-full">
    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4" data-acento-carrera><h1 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">Mi horario</h1></div>
        <div class="tw:p-5 tw:sm:p-6">
            @if(!$alumno)
                <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-amber-200 tw:bg-amber-50 tw:dark:bg-amber-500/15 tw:text-amber-800">Tu cuenta aún no tiene un registro de estudiante asociado. Solicita su revisión en Servicios Escolares.</div>
            @elseif(!$periodo)
                <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800">No hay un periodo escolar vigente para consultar tu horario.</div>
            @else
                <p><strong>{{ $alumno->nombre }} {{ $alumno->apaterno }} {{ $alumno->amaterno }}</strong> · {{ $alumno->cuenta }}</p>
                <p>{{ $carrera }} · {{ $periodo->periodo }}</p>
                <p>Clases correspondientes a las materias y grupos registrados en tu carga académica.</p>
                @if(empty($tabla))
                    <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800">Aún no hay clases programadas para tu carga académica en este periodo.</div>
                @else
                    @include('alumnos.partials.horario-cuadricula')
                @endif
                @if($pendientes->isNotEmpty())
                    <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-amber-200 tw:bg-amber-50 tw:dark:bg-amber-500/15 tw:text-amber-800">
                        <strong>Materias de tu carga sin horario registrado:</strong>
                        <ul>@foreach($pendientes as $materia)<li>{{ $materia->nombre }} · Grupo {{ $materia->grupo }}</li>@endforeach</ul>
                    </div>
                @endif
            @endif
        </div>
    </div>
</main>
</div>
@endsection
