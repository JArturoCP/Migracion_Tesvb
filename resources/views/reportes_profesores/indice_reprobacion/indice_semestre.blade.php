@extends('layouts.panel')
@section('title', 'Indice de reprobación')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-6/12 tw:w-10/12 tw:lg:ml-[25%] tw:px-2">
            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                    <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Indice de Reprobación {{ $carreras->nombre }}<br> (Semestres) </h3>
                </div>
                <div class="tw:p-5 tw:sm:p-6 tw:text-center">
                    @if($semestres!=null)
                        <div class="tw:w-full tw:lg:w-5/12 tw:lg:ml-[25%] tw:px-2">
                            <ul class="nav-stacked tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" style="border: 2px solid black; border-radius: 7px">
                                @foreach($semestres as $semestre)
                                    <li><a data-toggle="pill" href="#" onclick="window.location='{{ url('/indices_repro_prof/carrrera_sem_prof/'.$carreras->id_carrera.'/'.$semestre->id_semestre ) }}'"  style="border-bottom: 2px solid black"> {{$semestre->descripcion}}</a></li>

                                @endforeach
                            </ul>
                        </div>

                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection