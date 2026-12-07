@extends('layouts.panel')
@section('title', 'Periodos del examen')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <x-panel.encabezado titulo="Periodos del examen" :migas="['Examen general de conocimientos' => route('admin_examen_conocimientos')]" />
    <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Define y consulta los periodos de aplicación del examen y de publicación de resultados.</p>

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

    <!-- FORMULARIO -->
    <x-panel.tarjeta titulo="Nuevo periodo" class="tw:mb-6">
        <x-slot:acciones>
            <x-panel.boton variante="secundario" tamano="sm" href="{{ route('admin_examen_conocimientos') }}"><i class="fa fa-arrow-left"></i> Regresar</x-panel.boton>
        </x-slot:acciones>

        <form action="{{ route('admin.examen_general.periodos.guardar') }}" method="POST" class="tw:space-y-6">
            @csrf
            <x-panel.input etiqueta="Nombre del periodo" name="periodo" id="periodo" required />

            <div class="tw:grid tw:grid-cols-1 tw:gap-6 tw:lg:grid-cols-2">
                <fieldset class="tw:rounded-xl tw:border tw:border-gray-200 tw:p-4 tw:dark:border-gray-800">
                    <legend class="tw:px-2 tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Periodo de aplicación</legend>
                    <div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:sm:grid-cols-2">
                        <x-panel.input etiqueta="Inicio" type="date" name="periodo_examen_inicio" id="periodo_examen_inicio" required />
                        <x-panel.input etiqueta="Fin" type="date" name="periodo_examen_fin" id="periodo_examen_fin" required />
                    </div>
                </fieldset>

                <fieldset class="tw:rounded-xl tw:border tw:border-gray-200 tw:p-4 tw:dark:border-gray-800">
                    <legend class="tw:px-2 tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Publicación de resultados</legend>
                    <div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:sm:grid-cols-2">
                        <x-panel.input etiqueta="Inicio" type="date" name="periodo_resultado_inicio" id="periodo_resultado_inicio" required />
                        <x-panel.input etiqueta="Fin" type="date" name="periodo_resultado_fin" id="periodo_resultado_fin" required />
                    </div>
                </fieldset>
            </div>

            <div class="tw:flex tw:justify-end">
                <x-panel.boton type="submit"><i class="fa fa-floppy-o"></i> Guardar periodo</x-panel.boton>
            </div>
        </form>
    </x-panel.tarjeta>

    <!-- HISTORIAL -->
    <div class="tw:grid tw:grid-cols-1 tw:gap-6 tw:xl:grid-cols-2">
        @foreach ([['Historial de periodos de aplicación', $examen_gnral_periodo], ['Historial de publicación de resultados', $examen_periodo_resultados]] as [$tituloHistorial, $periodos])
        <x-panel.tarjeta :titulo="$tituloHistorial" sin-relleno>
            <div class="tw-tabla-contenedor tw:overflow-x-auto">
                <table class="tw-tabla-centrada tw-tabla tw-tabla-rayas">
                    <thead>
                        <tr>
                            <th>Periodo</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($periodos as $p)
                            <tr>
                                <td>{{ $p->periodo }}</td>
                                <td>{{ $p->fecha_inicio }}</td>
                                <td>{{ $p->fecha_fin }}</td>
                                <td>
                                    <div class="tw:inline-flex tw:gap-2">
                                        <x-panel.boton variante="contorno-primario" tamano="sm" href="{{ route('admin.examen_general.periodos.edit', $p->id_periodo_examen) }}" title="Editar" aria-label="Editar"><i class="fa fa-pencil"></i></x-panel.boton>

                                        <form action="{{ route('admin.examen_general.periodos.destroy', $p->id_periodo_examen) }}" method="POST" class="tw:inline">
                                            @csrf
                                            @method('DELETE')
                                            <x-panel.boton type="submit" variante="contorno-peligro" tamano="sm" title="Eliminar" aria-label="Eliminar"
                                                onclick="return TNotify.confirmAction(event, this, '¿Deseas eliminar este periodo?')"><i class="fa fa-trash"></i></x-panel.boton>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="tw:text-gray-500 tw:dark:text-gray-400">Sin periodos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-panel.tarjeta>
        @endforeach
    </div>

</div>
@endsection
