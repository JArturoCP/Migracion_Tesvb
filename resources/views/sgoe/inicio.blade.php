@extends('layouts.panel')
@section('title', 'SGOE')
@include('partials.panel.recursos_app')
@section('content')
@php
    // Accesos del menú anterior del SGOE (menu_sgoe: "Documentación"), uno por pestaña.
    $secciones = [
        ['titulo' => 'Procedimientos', 'texto' => 'Procedimientos autorizados con su clave y documento.', 'destino' => '#uno',
            'icono' => '<path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm8 1.5V8h4.5L14 3.5ZM8 12v2h8v-2H8Zm0 4v2h8v-2H8Z"/>'],
        ['titulo' => 'Formatos', 'texto' => 'Formatos vigentes para descargar y llenar.', 'destino' => '#dos',
            'icono' => '<path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm0 2v4h14V5H5Zm0 6v8h6v-8H5Zm8 0v8h6v-8h-6Z"/>'],
        ['titulo' => 'Lista maestra', 'texto' => 'Lista maestra de documentos autorizados (PDF).', 'destino' => '#tres',
            'icono' => '<path d="M4 5h2v2H4V5Zm4 0h12v2H8V5ZM4 11h2v2H4v-2Zm4 0h12v2H8v-2Zm-4 6h2v2H4v-2Zm4 0h12v2H8v-2Z"/>'],
    ];
@endphp
<div class="tw-pantalla" data-sgoe-inicio>
    <x-panel.encabezado titulo="SGOE" />
    @include('sgoe.menu_sgoe')

    <div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:md:grid-cols-3">
        @foreach ($secciones as $seccion)
            <a href="{{ url('/sgoe/documentacion') . $seccion['destino'] }}" data-panel-metrica
               class="tw:group tw:flex tw:items-start tw:gap-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:p-5 tw:transition tw:hover:border-brand-300 tw:hover:shadow-theme-sm tw:focus-visible:outline-2 tw:focus-visible:outline-brand-500 tw:dark:border-gray-800 tw:dark:bg-white/[0.03] tw:dark:hover:border-brand-500/40">
                <span class="tw:flex tw:size-11 tw:shrink-0 tw:items-center tw:justify-center tw:rounded-xl tw:bg-brand-50 tw:text-brand-500 tw:dark:bg-brand-500/15 tw:dark:text-brand-400" aria-hidden="true">
                    <svg class="tw:fill-current" width="22" height="22" viewBox="0 0 24 24">{!! $seccion['icono'] !!}</svg>
                </span>
                <span>
                    <span class="tw:block tw:text-base tw:font-medium tw:text-gray-800 tw:group-hover:text-brand-500 tw:dark:text-white/90">{{ $seccion['titulo'] }}</span>
                    <span class="tw:mt-1 tw:block tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">{{ $seccion['texto'] }}</span>
                </span>
            </a>
        @endforeach
    </div>
</div>
@endsection
