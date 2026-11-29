@extends('layouts.panel')
@section('title', 'Indice de reprobación')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                    <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Indices de Reprobación<br>{{ $carrera->nombre }}<br>Semestre: <b>{{ $semestre->descripcion }}</b><br><b>Docente:</b> </h3>
                </div>
                <div class="tw:p-5 tw:sm:p-6">
                    <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                        <ul class="nav-stacked tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" style="border: 2px solid black; border-radius: 7px">
                            @foreach($docentes as $docente)
                                <li><a data-toggle="pill" onclick="window.location='{{ url('/indices_repro_prof/carrrera_sem_prof_grup/'.$carrera->id_carrera.'/'.$semestre->id_semestre.'/'.$docente->id_personal.'/' ) }}'" href=""  style="border-bottom: 2px solid black">{{  $docente->nombrepro }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection