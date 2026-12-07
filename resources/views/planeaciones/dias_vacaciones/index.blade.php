@extends('layouts.panel')
@section('title', 'Fechas disponibles')
@include('partials.panel.recursos_app', ['datepicker' => true])
@include('partials.panel.avisos_modulos')
@push('cabeza')
    {{-- Font Awesome 5: lo usan los modales de alta y edición --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush

@section('content')
@php
    $pestana = session('editCalificacion') || session('successCalificacion') || old('_modal') === 'open_modal_calificacion' ? 'calificacion'
        : (session('editLaborales') || session('successLaborales') ? 'laborales' : 'vacaciones');
@endphp
<div class="tw-pantalla" data-modulo-planeaciones>
    <x-panel.encabezado titulo="Fechas disponibles" :migas="['Planeaciones' => null]" />

    <x-panel.pestanas :items="[
        ['etiqueta' => 'Periodo vacacional', 'destino' => '#dias-vacaciones-pane', 'id' => 'dias-vacaciones-tab', 'activa' => $pestana === 'vacaciones'],
        ['etiqueta' => 'Pase de calificación', 'destino' => '#calificacion-pane', 'id' => 'calificacion-tab', 'activa' => $pestana === 'calificacion'],
        ['etiqueta' => 'Días no laborales', 'destino' => '#laborales-pane', 'id' => 'laborales-tab', 'activa' => $pestana === 'laborales'],
    ]" />

    <div class="tab-content">
        {{-- Periodo vacacional --}}
        <div @class(['tab-pane', 'active' => $pestana === 'vacaciones']) id="dias-vacaciones-pane" role="tabpanel">
            @if($message = Session::get('success') ?? Session::get('successVacaciones'))
                <x-panel.alerta tipo="exito" class="tw:mb-4">{{ $message }}</x-panel.alerta>
            @endif
            <x-panel.tarjeta titulo="Fechas de periodo vacacional" sin-relleno>
                <x-slot:acciones>
                    <x-panel.boton tamano="sm" data-toggle="modal" data-target="#open_modal_vacaciones">+ Agregar</x-panel.boton>
                </x-slot:acciones>
                <x-panel.tabla>
                    <thead>
                    <tr><th>#</th><th>Inicio</th><th>Fin</th><th>Periodo</th><th class="tw:text-right">Acciones</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($planDiasVacaciones as $vacaciones)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $vacaciones->f_inicio }}</td>
                            <td>{{ $vacaciones->f_final }}</td>
                            <td>{{ $vacaciones->periodo?->periodo }}</td>
                            <td>
                                <div class="tw:flex tw:justify-end tw:gap-2">
                                    <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                                   data-target="#open_modal_editVacaciones{{ $vacaciones->id_vacaciones }}">Editar</x-panel.boton>
                                    <form action="{{ route('dias_vacaciones.destroy', $vacaciones->id_vacaciones) }}" method="POST"
                                          onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar estas fechas? No se puede deshacer.')">
                                        @csrf
                                        @method('DELETE')
                                        <x-panel.boton type="submit" variante="contorno-peligro" tamano="sm">Eliminar</x-panel.boton>
                                    </form>
                                </div>
                                @include('planeaciones.dias_vacaciones.edit', ['id' => $vacaciones->id_vacaciones])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="tw:text-center tw:text-gray-500">Sin fechas registradas.</td></tr>
                    @endforelse
                    </tbody>
                </x-panel.tabla>
            </x-panel.tarjeta>
        </div>

        {{-- Pase de calificación --}}
        <div @class(['tab-pane', 'active' => $pestana === 'calificacion']) id="calificacion-pane" role="tabpanel">
            @if($message = Session::get('successCalificacion'))
                <x-panel.alerta tipo="exito" class="tw:mb-4">{{ $message }}</x-panel.alerta>
            @endif
            <x-panel.tarjeta titulo="Fechas de pase de calificación" sin-relleno>
                <x-slot:acciones>
                    <x-panel.boton tamano="sm" data-toggle="modal" data-target="#open_modal_calificacion">+ Agregar</x-panel.boton>
                </x-slot:acciones>
                <x-panel.tabla>
                    <thead>
                    <tr><th>#</th><th>Inicio</th><th>Fin</th><th>Periodo</th><th class="tw:text-right">Acciones</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($paseCal as $calificaciones)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $calificaciones->f_inicio }}</td>
                            <td>{{ $calificaciones->f_final }}</td>
                            <td>{{ $calificaciones->periodo?->periodo }}</td>
                            <td>
                                <div class="tw:flex tw:justify-end tw:gap-2">
                                    <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                                   data-target="#open_modal_editCalificaciones{{ $calificaciones->id_pase }}">Editar</x-panel.boton>
                                    <form action="{{ route('fecha_calificacion.destroy', $calificaciones->id_pase) }}" method="POST"
                                          onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar estas fechas? No se puede deshacer.')">
                                        @csrf
                                        @method('DELETE')
                                        <x-panel.boton type="submit" variante="contorno-peligro" tamano="sm">Eliminar</x-panel.boton>
                                    </form>
                                </div>
                                @include('planeaciones.pase_cal.edit', ['id' => $calificaciones->id_pase])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="tw:text-center tw:text-gray-500">Sin fechas registradas.</td></tr>
                    @endforelse
                    </tbody>
                </x-panel.tabla>
            </x-panel.tarjeta>
        </div>

        {{-- Días no laborales --}}
        <div @class(['tab-pane', 'active' => $pestana === 'laborales']) id="laborales-pane" role="tabpanel">
            @if($message = Session::get('successLaborales'))
                <x-panel.alerta tipo="exito" class="tw:mb-4">{{ $message }}</x-panel.alerta>
            @endif
            <x-panel.tarjeta titulo="Días no laborales" sin-relleno>
                <x-slot:acciones>
                    <x-panel.boton tamano="sm" data-toggle="modal" data-target="#open_modal_laborale">+ Agregar</x-panel.boton>
                </x-slot:acciones>
                <x-panel.tabla>
                    <thead>
                    <tr><th>#</th><th>Fecha</th><th>Periodo</th><th class="tw:text-right">Acciones</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($planDiasNoLaborales as $planDiasNoLaborale)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $planDiasNoLaborale->fecha }}</td>
                            <td>{{ $planDiasNoLaborale->periodo?->periodo }}</td>
                            <td>
                                <div class="tw:flex tw:justify-end tw:gap-2">
                                    <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                                   data-target="#open_modal_editDiasnoLaborales{{ $planDiasNoLaborale->id_fecha }}">Editar</x-panel.boton>
                                    <form action="{{ route('plan-dias-no-laborale.destroy', $planDiasNoLaborale->id_fecha) }}" method="POST"
                                          onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar este día? No se puede deshacer.')">
                                        @csrf
                                        @method('DELETE')
                                        <x-panel.boton type="submit" variante="contorno-peligro" tamano="sm">Eliminar</x-panel.boton>
                                    </form>
                                </div>
                                @include('planeaciones.plan-dias-no-laborale.edit', ['id' => $planDiasNoLaborale->id_fecha])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="tw:text-center tw:text-gray-500">Sin días registrados.</td></tr>
                    @endforelse
                    </tbody>
                </x-panel.tabla>
            </x-panel.tarjeta>
        </div>
    </div>

    @include('planeaciones.dias_vacaciones.create')
    @include('planeaciones.pase_cal.create')
    @include('planeaciones.plan-dias-no-laborale.create')
</div>
@endsection
@include('partials.panel.abrir_modal')
