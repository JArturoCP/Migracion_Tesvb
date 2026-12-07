@extends('layouts.panel')
@section('title', 'Productos esperados')
@include('partials.panel.recursos_app')
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-planeaciones>
    <x-panel.encabezado titulo="Productos esperados" :migas="['Planeaciones' => null]" />

    @if ($message = Session::get('success'))
        <x-panel.alerta tipo="exito" class="tw:mb-4">{{ $message }}</x-panel.alerta>
    @endif

    <x-panel.tarjeta titulo="Productos" sin-relleno>
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#myModal">+ Agregar producto</x-panel.boton>
        </x-slot:acciones>
        @if($planProductos->isEmpty())
            <div class="tw:p-6"><x-panel.vacio titulo="Sin productos" mensaje="Aún no hay productos esperados registrados." /></div>
        @else
            <x-panel.tabla>
                <thead>
                <tr>
                    <th>#</th>
                    <th>Producto esperado</th>
                    <th class="tw:text-right">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($planProductos as $planProducto)
                    <tr>
                        <td>{{ $planProductos->firstItem() + $loop->index }}</td>
                        <td>{{ $planProducto->descripcion }}</td>
                        <td>
                            <div class="tw:flex tw:justify-end tw:gap-2">
                                <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                               data-target="#editModal{{ $planProducto->id_producto }}">Editar</x-panel.boton>
                                <form action="{{ route('plan-productos.destroy', $planProducto->id_producto) }}" method="POST"
                                      onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar el producto esperado? No se puede deshacer.')">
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
            <div class="tw:p-4">{{ $planProductos->links('pagination::panel') }}</div>
        @endif
    </x-panel.tarjeta>

    @foreach ($planProductos as $planProducto)
        @include('planeaciones.plan-producto.edit', ['planProducto' => $planProducto])
    @endforeach
    @include('planeaciones.plan-producto.create')
</div>
@endsection
@include('partials.panel.abrir_modal')
