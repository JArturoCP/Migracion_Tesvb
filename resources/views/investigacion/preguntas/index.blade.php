@extends('layouts.panel')
@section('title', 'Preguntas de informe')
@include('partials.panel.recursos_app')
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-investigacion>
    <x-panel.encabezado titulo="Preguntas de informe" :migas="['Investigación' => null]" />

    <x-panel.tarjeta titulo="Preguntas" sin-relleno>
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#preguntas">+ Nueva pregunta</x-panel.boton>
        </x-slot:acciones>
        @if($preguntas->isEmpty())
            <div class="tw:p-6"><x-panel.vacio titulo="Sin preguntas" mensaje="Aún no hay preguntas de informe registradas." /></div>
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
                @foreach($preguntas as $pregunta)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pregunta->descripcion }}</td>
                        <td>
                            <div class="tw:flex tw:justify-end tw:gap-2">
                                <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                               data-target="#preguntas_edit{{ $pregunta->id_pregunta }}">Editar</x-panel.boton>
                                <form action="{{ route('preguntas-informe.destroy', $pregunta->id_pregunta) }}" method="POST"
                                      onsubmit="return TNotify.confirmAction(event, this, '¿Deseas borrar esta pregunta?')">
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

    @foreach($preguntas as $pregunta)
        @include('investigacion.preguntas.edit')
    @endforeach
    @include('investigacion.preguntas.create')
</div>
@endsection
@include('partials.panel.abrir_modal')
