@extends('layouts.panel')
@section('title', 'Programas de estudio')
@include('partials.panel.recursos_app')
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-planeaciones>
    <x-panel.encabezado titulo="Programas de estudio" :migas="['Planeaciones' => null]" />

    <x-panel.tarjeta titulo="Carreras" subtitulo="Elige la carrera para gestionar sus materias.">
        @php $carreras = collect($materias_carrera)->filter(fn ($m) => isset($m[0])); @endphp
        @if($carreras->isEmpty())
            <x-panel.vacio titulo="Sin carreras" mensaje="No tienes materias asignadas en el periodo actual." />
        @else
            <ul class="tw:grid tw:gap-3 tw:sm:grid-cols-2 tw:lg:grid-cols-3">
                @foreach($carreras as $materias_carreras)
                    <li>
                        <a href="{{ url('get_carreras', $materias_carreras[0]->id_carrera) }}"
                           title="Gestionar materias de {{ $materias_carreras[0]->carrera }}"
                           class="tw:flex tw:h-full tw:items-center tw:justify-between tw:gap-3 tw:rounded-xl tw:border tw:border-gray-200 tw:px-4 tw:py-3 tw:text-sm tw:font-medium tw:text-gray-700 tw:transition tw:hover:border-brand-300 tw:hover:bg-brand-50 tw:hover:text-brand-600 tw:dark:border-gray-800 tw:dark:text-gray-300 tw:dark:hover:bg-brand-500/10">
                            <span>{{ $materias_carreras[0]->carrera }}</span>
                            <svg class="tw:shrink-0 tw:stroke-current" width="17" height="16" viewBox="0 0 17 16" fill="none" aria-hidden="true"><path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-panel.tarjeta>
</div>
@endsection
