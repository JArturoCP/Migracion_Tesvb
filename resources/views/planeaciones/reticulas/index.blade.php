@extends('layouts.panel')
@section('title', 'Retículas')
@include('partials.panel.recursos_app')
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-planeaciones>
    <x-panel.encabezado titulo="Retículas" :migas="['Planeaciones' => null]" />

    <x-panel.tarjeta titulo="Retículas" subtitulo="Elige una retícula para consultar sus materias.">
        @if(count($gnral_reticulas) === 0)
            <x-panel.vacio titulo="Sin retículas" mensaje="No hay retículas registradas." />
        @else
            <ul class="tw:grid tw:gap-3 tw:sm:grid-cols-2 tw:lg:grid-cols-4">
                @foreach($gnral_reticulas as $gnral_reticula)
                    <li>
                        <a href="{{ url('get_materias', $gnral_reticula['id_reticula']) }}"
                           title="Consultar materias de {{ $gnral_reticula['clave'] }}"
                           class="tw:flex tw:items-center tw:justify-between tw:gap-3 tw:rounded-xl tw:border tw:border-gray-200 tw:px-4 tw:py-3 tw:text-sm tw:font-medium tw:text-gray-700 tw:transition tw:hover:border-brand-300 tw:hover:bg-brand-50 tw:hover:text-brand-600 tw:dark:border-gray-800 tw:dark:text-gray-300 tw:dark:hover:bg-brand-500/10">
                            <span>{{ $gnral_reticula['clave'] }}</span>
                            <svg class="tw:shrink-0 tw:stroke-current" width="17" height="16" viewBox="0 0 17 16" fill="none" aria-hidden="true"><path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-panel.tarjeta>
</div>
@endsection
