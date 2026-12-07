@extends('layouts.panel')
@section('title', 'Resultados del examen')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <x-panel.encabezado titulo="Resultados del examen" :migas="['Examen general de conocimientos' => route('examen_conocimientos')]">
        <x-slot:extra>
            <x-panel.boton tamano="sm" href="{{ route('examen_general.pdf.oficial') }}"><i class="fa fa-file-pdf-o"></i> Descargar reporte</x-panel.boton>
        </x-slot:extra>
    </x-panel.encabezado>
    <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Consulta tu desempeño general y el detalle por módulos y secciones.</p>

    @if($resultado)
    <!-- Resumen -->
    <div class="tw:mb-6 tw:grid tw:grid-cols-1 tw:gap-4 tw:sm:grid-cols-3">
        @foreach ([['Calificación general', $resultado->calificacion_general.'%', 'fa-trophy'], ['Nivel obtenido', $resultado->nivel, 'fa-star'], ['Módulos evaluados', count($porModulo), 'fa-book']] as [$etiquetaResumen, $valorResumen, $iconoResumen])
        <div class="tw:flex tw:items-center tw:gap-4 tw:p-5 tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
            <span class="tw:flex tw:size-12 tw:shrink-0 tw:items-center tw:justify-center tw:rounded-xl tw:bg-brand-50 tw:text-brand-500 tw:dark:bg-brand-500/15 tw:dark:text-brand-400" aria-hidden="true">
                <i class="fa {{ $iconoResumen }} tw:text-xl"></i>
            </span>
            <div>
                <p class="tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">{{ $etiquetaResumen }}</p>
                <p class="tw:text-2xl tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">{{ $valorResumen }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <x-panel.tarjeta class="tw:mb-6">
        <x-panel.vacio titulo="Sin resultado" mensaje="Aún no existe un resultado disponible." />
    </x-panel.tarjeta>
    @endif

    @php
        // Color de la barra de desempeño según el porcentaje.
        $colorBarra = function ($porcentaje) {
            if ($porcentaje >= 90) { return 'tw:bg-green-500'; }
            if ($porcentaje >= 75) { return 'tw:bg-sky-500'; }
            if ($porcentaje >= 60) { return 'tw:bg-amber-500'; }
            return 'tw:bg-red-500';
        };
    @endphp

    <div class="tw:grid tw:grid-cols-1 tw:gap-6 tw:xl:grid-cols-2">
        @foreach ([['Resultados por módulo', 'Módulo', $porModulo, false], ['Resultados por sección', 'Sección', $porSeccion, true]] as [$tituloTabla, $columna, $filas, $esSeccion])
        <x-panel.tarjeta :titulo="$tituloTabla" sin-relleno>
            <div class="tw-tabla-contenedor tw:overflow-x-auto">
                <table class="tw-tabla tw-tabla-rayas">
                    <thead>
                        <tr>
                            <th>{{ $columna }}</th>
                            <th class="tw:text-center">Puntos obtenidos</th>
                            <th class="tw:text-center">Total de puntos</th>
                            <th class="tw:w-2/5">Desempeño</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filas as $fila)
                        <tr>
                            <td>{{ $esSeccion ? 'Sección '.$fila->id_seccion : $fila->nombre }}</td>
                            <td class="tw:text-center">{{ number_format($fila->puntos,2) }}</td>
                            <td class="tw:text-center">{{ number_format($fila->total_valor,2) }}</td>
                            <td>
                                <div class="tw:flex tw:items-center tw:gap-3">
                                    <div class="tw:h-2 tw:flex-1 tw:overflow-hidden tw:rounded-full tw:bg-gray-200 tw:dark:bg-gray-800" role="progressbar" aria-valuenow="{{ $fila->porcentaje }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="tw:h-full tw:rounded-full {{ $colorBarra($fila->porcentaje) }}" style="width:{{ $fila->porcentaje }}%;"></div>
                                    </div>
                                    <span class="tw:w-12 tw:text-right tw:text-sm tw:font-medium tw:text-gray-700 tw:dark:text-gray-300">{{ $fila->porcentaje }}%</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="tw:text-center tw:text-gray-500 tw:dark:text-gray-400">Sin resultados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-panel.tarjeta>
        @endforeach
    </div>

</div>
@endsection
