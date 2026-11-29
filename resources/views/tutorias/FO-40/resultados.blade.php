@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:bg-sky-100 tw:dark:bg-sky-500/15 tw:text-white tw:text-center">
                <h3>Resultados de Seguiminto a los Coordinadores de Carrera</h3>
            </div>
        </div>
    </div>
    <div class="tw:w-full tw:text-center">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:min-w-0 tw:flex-1 tw:px-2"></div>
            <div class="tw:min-w-0 tw:flex-1 tw:px-2"></div>
            <div class="tw:min-w-0 tw:flex-1 tw:px-2">
                <a  class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href=" {{url('/tutorias/FO-40/pdf/'.$periodo.'/') }} ">
                    Imprimir
                </a>
            </div>
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:px-2">
            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="table-responsive-lg tw-tabla tw-tabla-bordes">
                <tr>
                    <th>Carrera</th>
                    <th>Nombre</th>
                    <th>{{$datos[0]->res1}}</th>
                    <th>{{$datos[0]->res2}}</th>
                    <th>Comentario</th>
                </tr>
                @foreach ($datos as $dato)
                    <tr>
                        <td>{{$dato->carrera}}</td>
                        <td>{{$dato->nombre}}</td>
                        <th>{{$dato->se1}}</th>
                        <th>{{$dato->se2}}</th>
                        <th>{{$dato->com}}</th>
                    </tr>
                @endforeach
            </table>
</div>
        </div>
    </div>
    <dic class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:px-2">
            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="table-responsive-lg tw-tabla tw-tabla-bordes">
                <thead>
                    <th>Calificaciones</th>
                </thead>
                <tbody>
                    <td>Cumplió</td>
                    <td>No cumplió</td>
                    <td>Avance 75%</td>
                    <td>Avance 50%</td>
                    <td>Avance 25%</td>
                </tbody>
            </table>
</div>
        </div>
    </dic>
</div>
@endsection