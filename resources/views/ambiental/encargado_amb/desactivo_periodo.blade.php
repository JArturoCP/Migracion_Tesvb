@extends('layouts.panel')
@section('title', 'Envío de documentación')

@section('content')
    <x-panel.encabezado titulo="Envío de documentación" :migas="['Gestión ambiental' => null]" />
    <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Envía la documentación de tus procedimientos cuando haya un periodo ambiental activo.</p>

    <x-panel.tarjeta titulo="Periodo ambiental">
        <x-panel.vacio titulo="Sin periodo activo" mensaje="No se encuentra activo ningún periodo." />
    </x-panel.tarjeta>

    {{-- Aviso al abrir la pantalla --}}
    <x-panel.modal id="modal_sin_periodo" titulo="Sin periodo activo" tamano="sm">
        <x-panel.alerta tipo="advertencia">No se encuentra activo ningún periodo ambiental. Podrás enviar tu documentación cuando el jefe de gestión ambiental active uno.</x-panel.alerta>
        <x-slot:pie><x-panel.boton data-dismiss="modal">Aceptar</x-panel.boton></x-slot:pie>
    </x-panel.modal>
    <script>
        document.addEventListener('DOMContentLoaded', function () { window.PanelModal.abrir('modal_sin_periodo'); });
    </script>
@endsection
