@extends('layouts.panel')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

<div class="tw:w-full">

    <x-panel.encabezado titulo="Reporte final" :migas="['Examen general de conocimientos' => route('examen_conocimientos')]" />
    <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Calificación general, nivel y resultados por módulo del examen.</p>

    {{-- INFO ALUMNO --}}
    <x-panel.tarjeta titulo="Estudiante" class="tw:mb-6">
        <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
            {{ $alumno->nombre }} {{ $alumno->apaterno }} {{ $alumno->amaterno }}
        </h4>

        @if($resultado)
            <hr>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:text-center">
                <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
                    <p class="tw:mb-1"><b>Calificación general</b></p>
                    <span class="badge-soft tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-sm tw:font-medium tw:bg-brand-500 tw:text-white">
                        {{ $resultado->calificacion_general }}%
                    </span>
                </div>

                <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
                    <p class="tw:mb-1"><b>Nivel</b></p>
                    <span class="badge-soft tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-sm tw:font-medium tw:bg-green-100">
                        {{ $resultado->nivel }}
                    </span>
                </div>
            </div>
        @endif
    </x-panel.tarjeta>

    {{-- RESULTADOS --}}
    <x-panel.tarjeta titulo="Resultados por módulo" sin-relleno class="tw:mb-6">

        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
<table class="tw-tabla-centrada tw-tabla tw-tabla-rayas">
            <thead>
                <tr>
                    <th>Módulo</th>
                    <th>Puntos obtenidos</th>
                    <th>Total puntos</th>
                    <th>%</th>
                </tr>
            </thead>

            <tbody>
            @foreach($porModulo as $m)
                <tr>
                    <td><b>{{ $m->nombre }}</b></td>
                    <td>{{ number_format($m->puntos, 2) }}</td>
                    <td>{{ number_format($m->total_valor, 2) }}</td>
                    <td>
                        <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-sm tw:font-medium tw:bg-sky-100 tw:text-gray-800 tw:dark:text-white/90">
                            {{ $m->porcentaje }}%
                        </span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
</div>
    </x-panel.tarjeta>

    {{-- BOTÓN --}}
    <div class="tw:text-center">
        <a href="{{ route('egel.pdf.oficial') }}"
           target="_blank"
           class="btn-imprimir tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
            Descargar Reporte Oficial
        </a>
    </div>
</div>

</div>
@endsection