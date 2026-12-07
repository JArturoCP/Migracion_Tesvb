@extends('layouts.panel')
@section('title', 'Examen general de conocimientos')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <x-panel.encabezado titulo="Panel de administración" :migas="['Examen general de conocimientos' => null]" />
    <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Administra exámenes, docentes y periodos del examen de conocimientos generales.</p>

    @php
        $accesos = [
            ['url' => route('admin.examen_general.ver_resultados_docentes'), 'icono' => 'fa-bar-chart', 'titulo' => 'Resultados', 'texto' => 'Consulta los resultados de los docentes y expórtalos a Excel.'],
            ['url' => route('admin.examen_general.resultados'), 'icono' => 'fa-users', 'titulo' => 'Docentes', 'texto' => 'Agrega a la plantilla a los docentes que aprobaron el examen.'],
            ['url' => route('admin.examenes_generales.index'), 'icono' => 'fa-file-text-o', 'titulo' => 'Exámenes', 'texto' => 'Registra exámenes, carga sus preguntas y revísalas.'],
            ['url' => route('admin.examen_general.periodos.index'), 'icono' => 'fa-calendar', 'titulo' => 'Periodos', 'texto' => 'Define las fechas de aplicación y de publicación de resultados.'],
        ];
    @endphp

    <div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:sm:grid-cols-2 tw:xl:grid-cols-4">
        @foreach ($accesos as $a)
            <a href="{{ $a['url'] }}" class="tw:group tw:flex tw:flex-col tw:gap-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:p-5 tw:transition tw:hover:border-brand-300 tw:hover:shadow-theme-md tw:dark:border-gray-800 tw:dark:bg-white/[0.03] tw:dark:hover:border-brand-500/40">
                <span class="tw:flex tw:size-12 tw:items-center tw:justify-center tw:rounded-xl tw:bg-brand-50 tw:text-brand-500 tw:dark:bg-brand-500/15 tw:dark:text-brand-400" aria-hidden="true">
                    <i class="fa {{ $a['icono'] }} tw:text-xl"></i>
                </span>
                <span>
                    <span class="tw:block tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">{{ $a['titulo'] }}</span>
                    <span class="tw:mt-1 tw:block tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">{{ $a['texto'] }}</span>
                </span>
                <span class="tw:mt-auto tw:inline-flex tw:items-center tw:gap-1.5 tw:text-sm tw:font-medium tw:text-brand-500 tw:dark:text-brand-400">Abrir <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        @endforeach
    </div>
</div>
@endsection
