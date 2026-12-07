@extends('layouts.panel')
@section('title', 'Convocatorias')
@include('partials.panel.recursos_app', ['datatables' => true])
@include('partials.panel.avisos_modulos')
@push('cabeza')
    {{-- Font Awesome 5: lo usan los modales de documentos, alta y edición --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush

@section('content')
@php $administra = \App\Http\Middleware\PermisoModulos::permite('Investigacion Administrar Catalogos'); @endphp
<div class="tw-pantalla" data-modulo-investigacion>
    <x-panel.encabezado titulo="Convocatorias" :migas="['Investigación' => null]" />

    @if (session('error'))
        <x-panel.alerta tipo="error" class="tw:mb-4">{{ session('error') }}</x-panel.alerta>
    @endif
    @if (session('success'))
        <x-panel.alerta tipo="exito" class="tw:mb-4">{{ session('success') }}</x-panel.alerta>
    @endif

    <x-panel.tarjeta titulo="Convocatorias">
        @if($administra)
            <x-slot:acciones>
                <x-panel.boton tamano="sm" data-toggle="modal" data-target="#modal-convocatoria">+ Agregar convocatoria</x-panel.boton>
            </x-slot:acciones>
        @endif
        <x-panel.tabla id="table-convocatoria" compacta>
            <thead>
            <tr>
                <th>#</th>
                <th>Tipo</th>
                <th>Convocatoria</th>
                <th>Inicio</th>
                <th>Término</th>
                <th class="tw:text-right">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($convocatorias as $convocatoria)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($convocatoria->estadoconv)
                            <x-panel.badge tono="info">{{ $convocatoria->estadoconv->desc_estado }}</x-panel.badge>
                        @endif
                    </td>
                    <td>{{ $convocatoria->observaciones }}</td>
                    <td class="tw:whitespace-nowrap">{{ $convocatoria->fecha_inicio }}</td>
                    <td class="tw:whitespace-nowrap">{{ $convocatoria->fecha_fin }}</td>
                    <td>
                        <div class="tw:flex tw:flex-nowrap tw:items-center tw:justify-end tw:gap-2">
                            @include('investigacion.componentes.documentos', [
                                'modal' => 'documento-convocatoria-'.$convocatoria->id_convocatoria,
                                'propietario_id' => $convocatoria->id_convocatoria,
                                'propietario_type' => 'App\Models\investigacion\InvConvocatoria',
                                'propietario' => $convocatoria,
                                'class_boton' => 'btn-sm',
                                'evaluacion' => false,
                            ])
                            @if($administra)
                                <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                               data-target="#modal-edit-convocatoria{{ $convocatoria->id_convocatoria }}">Editar</x-panel.boton>
                                <form action="{{ route('investigacion-g-convocatoria.destroy', $convocatoria->id_convocatoria) }}" method="POST"
                                      onsubmit="return TNotify.confirmAction(event, this, '¿Está seguro de eliminar este registro?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-panel.boton type="submit" variante="contorno-peligro" tamano="sm">Eliminar</x-panel.boton>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </x-panel.tabla>
    </x-panel.tarjeta>

    @if($administra)
        @foreach ($convocatorias as $convocatoria)
            @include('investigacion.convocatorias.edit')
        @endforeach
        @include('investigacion.convocatorias.create')
    @endif
</div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#table-convocatoria').DataTable({ pageLength: 10, lengthMenu: [[10, 20, 50, -1], [10, 20, 50, 'Todos']] });
            @if($errors->any() && old('id_convocatoria'))
                $('#modal-edit-convocatoria{{ old('id_convocatoria') }}').modal('show');
            @elseif($errors->any() && old('propietario_id'))
                $('#documento-convocatoria-{{ old('propietario_id') }}').modal('show');
            @elseif($errors->any())
                $('#modal-convocatoria').modal('show');
            @endif
        });
    </script>
@endpush
