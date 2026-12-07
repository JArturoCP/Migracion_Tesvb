@extends('layouts.panel')
@section('title', 'Ejes de evaluación')
@include('partials.panel.recursos_app')
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-planeaciones>
    <x-panel.encabezado titulo="Ejes de evaluación" :migas="['Planeaciones' => null]" />

    @if ($message = Session::get('success'))
        <x-panel.alerta tipo="exito" class="tw:mb-4">{{ $message }}</x-panel.alerta>
    @endif

    <x-panel.tarjeta titulo="Ejes" sin-relleno>
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#modal-eje">+ Nuevo eje</x-panel.boton>
        </x-slot:acciones>
        @if($ejes->isEmpty())
            <div class="tw:p-6"><x-panel.vacio titulo="Sin ejes" mensaje="Aún no hay ejes de evaluación registrados." /></div>
        @else
            <x-panel.tabla>
                <thead>
                <tr>
                    <th>#</th>
                    <th>Eje</th>
                    <th class="tw:text-right">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach($ejes as $datos)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $datos->descripcion }}</td>
                        <td>
                            <div class="tw:flex tw:justify-end tw:gap-2">
                                <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal" data-target="#modal-edit-eje{{ $datos->id }}">Editar</x-panel.boton>
                                <form method="POST" action="{{ route('ejes.destroy', $datos->id) }}"
                                      onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar el eje? No se puede deshacer.')">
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

    @foreach($ejes as $eje)
        @include('planeaciones.ejes.edit', ['eje' => $eje])
    @endforeach
    @include('planeaciones.ejes.create')
</div>
@endsection
@include('partials.panel.abrir_modal')
