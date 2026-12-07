@extends('layouts.panel')
@section('title', 'Factores de evaluación')
@include('partials.panel.recursos_app')
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-planeaciones>
    <x-panel.encabezado titulo="Factores de evaluación" :migas="['Planeaciones' => null]" />

    @if ($message = Session::get('success'))
        <x-panel.alerta tipo="exito" class="tw:mb-4">{{ $message }}</x-panel.alerta>
    @endif

    <x-panel.tarjeta titulo="Factores" sin-relleno>
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#modal-factor">+ Agregar factor</x-panel.boton>
        </x-slot:acciones>
        @if($factores->isEmpty())
            <div class="tw:p-6"><x-panel.vacio titulo="Sin factores" mensaje="Aún no hay factores de evaluación registrados." /></div>
        @else
            <x-panel.tabla>
                <thead>
                <tr>
                    <th>#</th>
                    <th>Factor</th>
                    <th>Eje</th>
                    <th class="tw:text-right">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach($factores as $f)
                    <tr>
                        <td>{{ $factores->firstItem() + $loop->index }}</td>
                        <td>{{ $f->desc_factor }}</td>
                        <td>
                            @if($f->getEjes)
                                <x-panel.badge tono="gris">{{ $f->getEjes->descripcion }}</x-panel.badge>
                            @else
                                <span class="tw:text-gray-400">Sin eje</span>
                            @endif
                        </td>
                        <td>
                            <div class="tw:flex tw:justify-end tw:gap-2">
                                <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal" data-target="#modal-edit-factor{{ $f->id_factor }}">Editar</x-panel.boton>
                                <form method="POST" action="{{ route('factores.destroy', $f->id_factor) }}"
                                      onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar el factor? No se puede deshacer.')">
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
            <div class="tw:p-4">{{ $factores->links('pagination::panel') }}</div>
        @endif
    </x-panel.tarjeta>

    @foreach($factores as $f)
        @include('planeaciones.Vista_administrador.EditFactores', ['factor' => $f])
    @endforeach
    @include('planeaciones.Vista_administrador.CreateFactores')
</div>
@endsection
@include('partials.panel.abrir_modal')
