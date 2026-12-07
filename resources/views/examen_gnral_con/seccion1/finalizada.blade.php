@extends('layouts.panel')
@section('title', 'Sección finalizada')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <x-panel.encabezado :titulo="'Sección '.$id_seccion.' finalizada'" :migas="['Examen general de conocimientos' => route('examen_conocimientos')]" />
    <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Tus respuestas de esta sección quedaron registradas.</p>

    <x-panel.tarjeta titulo="Sección completada" class="tw:max-w-2xl">
        <x-panel.alerta tipo="exito" titulo="Has completado correctamente la sección del examen.">
            Tus respuestas han sido registradas correctamente.
        </x-panel.alerta>
        <div class="tw:mt-4">
            <x-panel.boton href="{{ url('/examen_conocimientos') }}"><i class="fa fa-home"></i> Regresar al menú principal</x-panel.boton>
        </div>
    </x-panel.tarjeta>

    {{-- Aviso al terminar la sección --}}
    <x-panel.modal id="modal_seccion_finalizada" titulo="Sección finalizada" tamano="sm" estatico>
        <x-panel.alerta tipo="exito">Has completado correctamente la sección del examen. Tus respuestas han sido registradas.</x-panel.alerta>
        <x-slot:pie>
            <x-panel.boton href="{{ url('/examen_conocimientos') }}"><i class="fa fa-home"></i> Regresar al menú principal</x-panel.boton>
        </x-slot:pie>
    </x-panel.modal>
    <script>
        document.addEventListener('DOMContentLoaded', function () { window.PanelModal.abrir('modal_seccion_finalizada'); });
    </script>

</div>
@endsection
