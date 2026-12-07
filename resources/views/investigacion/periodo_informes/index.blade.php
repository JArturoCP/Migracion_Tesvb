@extends('layouts.panel')
@section('title', 'Fechas de informes')
@include('partials.panel.recursos_app')
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-investigacion>
    <x-panel.encabezado titulo="Fechas de informes" :migas="['Investigación' => null]" />

    <x-panel.tarjeta titulo="Periodos de envío de informes" sin-relleno>
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#modalperiodo">+ Agregar fecha</x-panel.boton>
        </x-slot:acciones>
        @if($inv_periodo_envio_inf->isEmpty())
            <div class="tw:p-6"><x-panel.vacio titulo="Sin periodos" mensaje="No hay periodos de informes registrados." /></div>
        @else
            <x-panel.tabla id="tabla-metas">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Inicio</th>
                    <th>Término</th>
                    <th>Observación</th>
                    <th class="tw:text-right">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach($inv_periodo_envio_inf as $inv_periodo)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="tw:whitespace-nowrap">{{ $inv_periodo->fecha_inicio?->format('d-m-Y') }}</td>
                        <td class="tw:whitespace-nowrap">{{ $inv_periodo->fecha_fin?->format('d-m-Y') }}</td>
                        <td>{{ $inv_periodo->observacion }}</td>
                        <td>
                            <div class="tw:flex tw:justify-end tw:gap-2">
                                <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                               data-target="#modal-edit-periodo{{ $inv_periodo->id_periodo_envio_inf }}">Editar</x-panel.boton>
                                <form action="{{ route('periodos-informes.destroy', $inv_periodo->id_periodo_envio_inf) }}" method="POST"
                                      onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar el periodo? No se puede deshacer.')">
                                    @csrf
                                    @method('DELETE')
                                    <x-panel.boton type="submit" variante="contorno-peligro" tamano="sm">Eliminar</x-panel.boton>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </x-panel.tabla>
        @endif
    </x-panel.tarjeta>

    @foreach($inv_periodo_envio_inf as $inv_periodo)
        @include('investigacion.periodo_informes.edit')
    @endforeach
    @include('investigacion.periodo_informes.create')
</div>
@endsection

@push('scripts')
    <script>
        $(function () {
            @if($errors->any() && old('mode'))
                $('#modalperiodo').modal('show');
            @elseif($errors->any() && old('id_periodo_envio_inf'))
                $('#modal-edit-periodo{{ old('id_periodo_envio_inf') }}').modal('show');
            @endif
        });
    </script>
@endpush
