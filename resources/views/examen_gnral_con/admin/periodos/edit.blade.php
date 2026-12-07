@extends('layouts.panel')
@section('title', 'Editar periodo')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <x-panel.encabezado titulo="Editar periodo" :migas="['Examen general de conocimientos' => route('admin_examen_conocimientos'), 'Periodos' => route('admin.examen_general.periodos.index')]" />
    <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Actualiza las fechas de aplicación y publicación del examen.</p>

    <!-- Mensajes -->
    @if(session('success'))
        <x-panel.alerta tipo="exito" class="tw:mb-6">
            {{ session('success') }}
        </x-panel.alerta>
    @endif

    @if($errors->any())
        <x-panel.alerta tipo="error" class="tw:mb-6">
            <ul class="tw:mb-0 tw:list-disc tw:pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-panel.alerta>
    @endif

    <x-panel.tarjeta titulo="Datos del periodo">
        <form id="form_actualizar_periodo" action="{{ route('admin.examen_general.periodos.update', $examen_gnral_periodo->id_periodo_examen) }}" method="POST" class="tw:space-y-6">
            @csrf
            @method('PUT')

            <x-panel.input etiqueta="Nombre del periodo" name="periodo" id="periodo" value="{{ $examen_gnral_periodo->periodo }}" required />

            <div class="tw:grid tw:grid-cols-1 tw:gap-6 tw:lg:grid-cols-2">
                <!-- Aplicación -->
                <fieldset class="tw:rounded-xl tw:border tw:border-gray-200 tw:p-4 tw:dark:border-gray-800">
                    <legend class="tw:px-2 tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Periodo de aplicación</legend>
                    <div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:sm:grid-cols-2">
                        <x-panel.input etiqueta="Inicio" type="date" name="periodo_examen_inicio" id="periodo_examen_inicio"
                            value="{{ \Carbon\Carbon::parse($examen_gnral_periodo->fecha_inicio)->format('Y-m-d') }}" required />
                        <x-panel.input etiqueta="Fin" type="date" name="periodo_examen_fin" id="periodo_examen_fin"
                            value="{{ \Carbon\Carbon::parse($examen_gnral_periodo->fecha_fin)->format('Y-m-d') }}" required />
                    </div>
                </fieldset>

                <!-- Resultados -->
                <fieldset class="tw:rounded-xl tw:border tw:border-gray-200 tw:p-4 tw:dark:border-gray-800">
                    <legend class="tw:px-2 tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Publicación de resultados</legend>
                    <div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:sm:grid-cols-2">
                        <x-panel.input etiqueta="Inicio" type="date" name="periodo_resultado_inicio" id="periodo_resultado_inicio"
                            value="{{ \Carbon\Carbon::parse($examen_periodo_resultados->fecha_inicio)->format('Y-m-d') }}" required />
                        <x-panel.input etiqueta="Fin" type="date" name="periodo_resultado_fin" id="periodo_resultado_fin"
                            value="{{ \Carbon\Carbon::parse($examen_periodo_resultados->fecha_fin)->format('Y-m-d') }}" required />
                    </div>
                </fieldset>
            </div>
        </form>

        <!-- ELIMINAR (formulario aparte) -->
        <form id="form_eliminar_periodo" action="{{ route('admin.examen_general.periodos.destroy', $examen_gnral_periodo->id_periodo_examen) }}"
              method="POST"
              onsubmit="return TNotify.confirmAction(event, this, '¿Deseas eliminar este periodo?')">
            @csrf
            @method('DELETE')
        </form>

        <!-- BOTONES -->
        <div class="tw:mt-6 tw:flex tw:flex-wrap tw:items-center tw:justify-between tw:gap-3 tw:border-t tw:border-gray-100 tw:pt-4 tw:dark:border-gray-800">
            <x-panel.boton type="submit" form="form_eliminar_periodo" variante="contorno-peligro"><i class="fa fa-trash"></i> Eliminar periodo</x-panel.boton>
            <div class="tw:flex tw:flex-wrap tw:gap-3">
                <x-panel.boton variante="secundario" href="{{ route('admin.examen_general.periodos.index') }}">Cancelar</x-panel.boton>
                <x-panel.boton type="submit" form="form_actualizar_periodo"><i class="fa fa-floppy-o"></i> Guardar cambios</x-panel.boton>
            </div>
        </div>
    </x-panel.tarjeta>

</div>
@endsection
