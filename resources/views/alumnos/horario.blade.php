@extends('layouts.panel')
@section('title', 'Mi horario')
@include('partials.panel.recursos_app')
@include('alumnos.partials.horario-estilos')
@section('content')
<div class="tw-pantalla horario-pantalla">
<main class="tw:w-full">
    <div class="horario-contenedor tw:mb-4 tw:rounded-2xl tw:border">
        <div class="horario-titulo tw:rounded-t-2xl tw:border-b tw:px-5 tw:py-4" data-acento-carrera><h1 class="tw:text-base tw:font-medium">Mi horario</h1></div>
        <div class="tw:p-5 tw:sm:p-6">
            @if(!$alumno)
                <div class="horario-mensaje horario-mensaje-aviso tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm">Tu cuenta aún no tiene un registro de estudiante asociado. Solicita su revisión en Servicios Escolares.</div>
            @elseif(!$periodo)
                <div class="horario-mensaje tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm">No hay un periodo escolar vigente para consultar tu horario.</div>
            @else
                <p><strong>{{ $alumno->nombre }} {{ $alumno->apaterno }} {{ $alumno->amaterno }}</strong> · {{ $alumno->cuenta }}</p>
                <p>{{ $carrera }} · {{ $periodo->periodo }}</p>
                <p>Clases correspondientes a las materias y grupos registrados en tu carga académica.</p>
                @if(empty($tabla))
                    <div class="horario-mensaje tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm">Aún no hay clases programadas para tu carga académica en este periodo.</div>
                @else
                    @include('alumnos.partials.horario-cuadricula')
                @endif
                @if($pendientes->isNotEmpty())
                    <div class="horario-mensaje horario-mensaje-aviso tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm">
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
