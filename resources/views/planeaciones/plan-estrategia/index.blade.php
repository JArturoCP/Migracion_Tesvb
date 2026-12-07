@extends('layouts.panel')
@section('title', 'Estrategias')
@include('partials.panel.recursos_app')
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-planeaciones>
    <x-panel.encabezado titulo="Estrategias" :migas="['Planeaciones' => null]" />

    @if ($message = Session::get('success'))
        <x-panel.alerta tipo="exito" class="tw:mb-4">{{ $message }}</x-panel.alerta>
    @endif

    <x-panel.tarjeta titulo="Estrategias" sin-relleno>
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#open_modal_estrategia">+ Agregar estrategia</x-panel.boton>
        </x-slot:acciones>
        @if($planEstrategias->isEmpty())
            <div class="tw:p-6"><x-panel.vacio titulo="Sin estrategias" mensaje="Aún no hay estrategias registradas." /></div>
        @else
            <x-panel.tabla>
                <thead>
                <tr>
                    <th>#</th>
                    <th>Descripción</th>
                    <th class="tw:text-right">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($planEstrategias as $planEstrategia)
                    <tr>
                        <td>{{ $planEstrategias->firstItem() + $loop->index }}</td>
                        <td>{{ $planEstrategia->estrategias }}</td>
                        <td>
                            <div class="tw:flex tw:justify-end tw:gap-2">
                                <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                               data-target="#editModal{{ $planEstrategia->id_estrategia }}">Editar</x-panel.boton>
                                <form action="{{ route('plan-estrategia.destroy', $planEstrategia->id_estrategia) }}" method="POST"
                                      onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar la estrategia? No se puede deshacer.')">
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
            <div class="tw:p-4">{{ $planEstrategias->links('pagination::panel') }}</div>
        @endif
    </x-panel.tarjeta>

    @foreach ($planEstrategias as $planEstrategia)
        @include('planeaciones.plan-estrategia.edit', ['planEstrategia' => $planEstrategia])
    @endforeach
    @include('planeaciones.plan-estrategia.create')
</div>
@endsection
@include('partials.panel.abrir_modal')
