@extends('layouts.panel')
@section('title', 'Ambiental')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <main class="tw:w-full tw:lg:w-full tw:px-2">


        <x-panel.encabezado titulo="Documentación en modificación" :migas="['Gestión ambiental' => null]" />
        <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Periodo {{ $periodo[0]->nombre_periodo_amb }}: procedimientos cuya documentación está en proceso de modificación.</p>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:px-2">
                <ul class="tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800">
                    <li  > <a href="{{url('/ambiental/ver_documentacion_ambiental')}}">Autorizar documentación</a></li>
                    <li class="active" ><a href="#">Proceso de Modificación</a>
                    </li>

                    <li  > <a href="{{url('/ambiental/documentacion_autorizada/')}}">Documentación Autorizada</a></li>
                </ul>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div  class="tw:w-full tw:lg:w-10/12 tw:xl:ml-[8.3333%] tw:px-2">
                <x-panel.tarjeta titulo="Procedimientos en modificación" sin-relleno class="tw:mb-6">
                    <div class="tw-tabla-contenedor tw:overflow-x-auto">
<table id="tabla_envio" class="tw-tabla tw-tabla-rayas">
                    <thead>
                    <tr>

                        <th>Procedimiento</th>
                        <th>Nombre del encargado</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($encargados as $encargado)
                    <tr >
                        <td>{{ $encargado->nom_procedimiento }}</td>
                        <td>{{ $encargado->nombre }}</td>


                    </tr>
                    @endforeach

                    </tbody>
                </table>
</div>
                </x-panel.tarjeta>
            </div>
        </div>
    </main>
</div>
@endsection