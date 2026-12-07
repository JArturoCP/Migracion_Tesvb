@extends('layouts.panel')
@section('title', 'Área concluida')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <x-panel.encabezado titulo="Área concluida" :migas="['Examen general de conocimientos' => route('examen_conocimientos')]" />
    <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Tus respuestas del área quedaron registradas. Continúa con la siguiente área del examen.</p>

    <x-panel.tarjeta titulo="Siguiente área" class="tw:max-w-2xl">
        <x-panel.alerta tipo="exito">Has concluido el área: <strong>{{ $moduloActual->nombre }}</strong></x-panel.alerta>
        <p class="tw:mt-4 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">Prepárate para comenzar la siguiente área.</p>
        <div class="tw:mt-4">
            <x-panel.boton href="{{ route('examen_general.seccion.pregunta', ['id_seccion' => $id_seccion, 'page' => $nextPage]) }}"><i class="fa fa-arrow-right"></i> Comenzar siguiente área</x-panel.boton>
        </div>
    </x-panel.tarjeta>

    {{-- Aviso al concluir el área --}}
    <x-panel.modal id="modal_area_concluida" titulo="Área concluida" tamano="sm" estatico>
        <x-panel.alerta tipo="exito">Has concluido el área: <strong>{{ $moduloActual->nombre }}</strong></x-panel.alerta>
        <p class="tw:mt-4 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">Prepárate para comenzar la siguiente área.</p>
        <x-slot:pie>
            <x-panel.boton href="{{ route('examen_general.seccion.pregunta', ['id_seccion' => $id_seccion, 'page' => $nextPage]) }}"><i class="fa fa-arrow-right"></i> Comenzar siguiente área</x-panel.boton>
        </x-slot:pie>
    </x-panel.modal>
    <script>
        document.addEventListener('DOMContentLoaded', function () { window.PanelModal.abrir('modal_area_concluida'); });
    </script>

</div>
@endsection
