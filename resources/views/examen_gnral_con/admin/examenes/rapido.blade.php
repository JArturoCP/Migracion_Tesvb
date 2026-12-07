@extends('layouts.panel')
@section('title', 'Carga rápida del examen')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

<x-panel.encabezado titulo="Cargar examen rápido" :migas="['Examen general de conocimientos' => route('admin_examen_conocimientos'), 'Exámenes' => route('admin.examenes_generales.index')]" />
<p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Carga las preguntas de una sección y módulo del examen en un solo paso.</p>

<form method="POST" action="{{ route('admin.examen_general.guardarRapido') }}">
    @csrf

    {{-- ID EXAMEN OCULTO --}}
    <input type="hidden" name="id_examen_egel" value="{{ $examen->id_examen_egel }}">
    <input type="hidden" name="id_carrera" value="{{ $examen->id_carrera }}">

    <div class="tw:grid tw:grid-cols-1 tw:gap-6 tw:xl:grid-cols-3">

        <x-panel.tarjeta titulo="Datos del examen" class="tw:xl:col-span-1">
            <div class="tw:space-y-4">
                <x-panel.input etiqueta="Carrera" id="carrera_examen" value="{{ $examen->carrera }}" readonly />
                <x-panel.input etiqueta="Nombre del examen" name="nombre" id="nombre_examen" value="{{ $examen->nombre }}" />
                <x-panel.input etiqueta="Sección" name="seccion" id="seccion_examen" placeholder="Ej. Área 1" />
                <x-panel.input etiqueta="Módulo" name="modulo" id="modulo_examen" placeholder="Ej. Legislación" />
            </div>
        </x-panel.tarjeta>

        <x-panel.tarjeta titulo="Preguntas" subtitulo="Escribe una pregunta por bloque y marca con * la respuesta correcta. Acepta fórmulas LaTeX." class="tw:xl:col-span-2">
            <div class="tw:space-y-4">
                {{-- EJEMPLO --}}
                <div class="tw:rounded-lg tw:border-l-4 tw:border-brand-500 tw:bg-gray-50 tw:p-4 tw:text-sm tw:whitespace-pre-line tw:text-gray-700 tw:dark:bg-white/[0.03] tw:dark:text-gray-300"><span class="tw:font-semibold">Ejemplo con fórmula matemática:</span>

39.- Lee el caso y responde. Un hotel tiene 50 habitaciones y 35 están ocupadas.

$$
\frac{35}{50}\times100
$$

A) 60%
B) 65%
C) 70% *
D) 75%</div>

                {{-- PREGUNTAS --}}
                <x-panel.textarea etiqueta="Contenido" name="contenido" id="contenido" rows="15" placeholder="Escribe preguntas usando fórmulas LaTeX..."></x-panel.textarea>

                {{-- VISTA PREVIA --}}
                <div>
                    <x-panel.etiqueta>Vista previa</x-panel.etiqueta>
                    <div id="preview" class="tw:min-h-36 tw:rounded-lg tw:border tw:border-gray-200 tw:p-4 tw:text-sm tw:text-gray-800 tw:dark:border-gray-800 tw:dark:text-white/90"></div>
                </div>
            </div>
        </x-panel.tarjeta>

    </div>

    {{-- BOTONES --}}
    <div class="tw:mt-6 tw:flex tw:flex-wrap tw:justify-end tw:gap-3">
        <x-panel.boton variante="secundario" href="{{ route('admin.examenes_generales.index') }}">Cancelar</x-panel.boton>
        <x-panel.boton type="submit"><i class="fa fa-floppy-o"></i> Guardar preguntas</x-panel.boton>
    </div>
</form>

{{-- MATHJAX --}}
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

{{-- PREVIEW EN VIVO --}}
<script>

const textarea = document.getElementById('contenido');
const preview = document.getElementById('preview');

textarea.addEventListener('input', function () {

    preview.innerHTML = this.value.replace(/\n/g, '<br>');

    if (window.MathJax && typeof MathJax.typesetPromise === 'function') {
        MathJax.typesetPromise([preview]);
    }

});

</script>

</div>
@endsection
