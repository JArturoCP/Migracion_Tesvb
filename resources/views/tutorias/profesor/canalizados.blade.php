@extends('layouts.panel')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <div align="center">
        <h2>Tutorados Canalizados</h2>
    </div>
    <div class="tw:w-full">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="col-12">
                <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4">
                        @foreach($datos as $carrera)
                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:text-brand-500 tw:hover:underline tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" type="button" data-toggle="collapse" data-target="#target_{{$carrera->id_carrera}}" aria-expanded="true" aria-controls="ISC">
                                {{$carrera->nombre}}
                            </button>
                        @endforeach
                    </div>
                    <div class="tw:p-5 tw:sm:p-6 tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="content-info">
                        @if($carreras1 != null)
                            @foreach($carreras1 as $carrera)
                                <div class="accordion" id="accordionExample">
                                    <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                        <div id="target_{{$carrera->id_carrera}}" class="collapse" data-parent="#accordionExample">
                                            <div class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">
                                                <h2 align="center">{{$carrera->grupo}}</h2>
                                            </div>
                                            <div class="tw:p-5 tw:sm:p-6">
                                                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">Nombre</th>
                                                        <th scope="col">Carrera</th>
                                                        <th scope="col">Grupo</th>
                                                        <th scope="col">Acciones</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>{{$carrera->nombre}} {{$carrera->apaterno}} {{$carrera->amaterno}}</td>
                                                        <td>{{$carrera->siglas}}</td>
                                                        <td>{{$carrera->grupo}}</td>
                                                        <td>
                                                            <form method="post">
                                                                <a  href="{{route('canalizados.edit',$carrera->id_canalizacion)}}">Editar</a>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" style="width: 18rem">
                                <div class="tw:p-5 tw:sm:p-6">
                                    <h5 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">No hay tutorados canalizados</h5>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
        <div id="container" style="width: 100%; height: 400px"></div>
    </div>
</div>
@endsection