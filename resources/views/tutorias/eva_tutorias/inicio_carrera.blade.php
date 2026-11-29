@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:bg-sky-100 tw:dark:bg-sky-500/15 tw:text-white tw:text-center">
                <h4 >Evaluación del tutor</h4>

            </div>

        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <p><br></p>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        @foreach($cordinador_carrera as $cordinador_carrera)
        <div class="tw:w-5/12 tw:ml-[8.3333%] tw:px-2">
            <div class="text-black tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:text-center">
                <br>
                <h4 >Carrera: {{ $cordinador_carrera->nombre }}</h4>
                <br>
                <a  class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="{{url('/tutoras_evaluacion/resultado_tutorias_jefe/'.$cordinador_carrera->id_asigna_coordinador.' ')}}">ver</a>
            </div>

        </div>
        @endforeach
    </div>


</div>
@endsection