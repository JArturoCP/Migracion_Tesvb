@extends('layouts.panel')
@section('title', 'Examen de conocimientos generales')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <x-panel.encabezado :titulo="$moduloActual ? 'Área: '.$moduloActual->nombre : 'Examen de conocimientos generales'" :migas="['Examen general de conocimientos' => route('examen_conocimientos')]" />
    <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Elige una respuesta en cada pregunta y guarda para continuar.</p>

    <form method="POST" action="{{ route('examen_general.seccion.responder', $id_seccion) }}" class="tw:max-w-3xl">
        @csrf

        {{-- Datos de la página actual --}}
        <input type="hidden" name="page" value="{{ $paginaActual }}">
        <input type="hidden" name="id_seccion" value="{{ $id_seccion }}">

        @if ($errors->any())
            <x-panel.alerta tipo="error" class="tw:mb-6">
                Debes responder todas las preguntas antes de continuar.
            </x-panel.alerta>
        @endif

        <div class="tw:space-y-4">
            @foreach($preguntas as $pregunta)
                <fieldset class="tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:p-5 tw:sm:p-6 tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
                    <legend class="tw:sr-only">Pregunta {{ $pregunta->numero_pregunta }}</legend>
                    <p class="tw:mb-4 tw:text-sm tw:font-medium tw:text-gray-800 tw:dark:text-white/90">
                        <span class="tw:font-semibold tw:text-brand-500">{{ $pregunta->numero_pregunta }}.</span>
                        {!! nl2br(e($pregunta->pregunta)) !!}
                    </p>

                    <div class="tw:space-y-2">
                        @foreach($respuestas[$pregunta->id_pregunta] ?? [] as $r)
                            <label class="tw:flex tw:cursor-pointer tw:items-center tw:gap-3 tw:rounded-lg tw:border tw:border-gray-200 tw:px-4 tw:py-3 tw:text-sm tw:text-gray-700 tw:transition tw:hover:border-brand-300 tw:has-checked:border-brand-500 tw:has-checked:bg-brand-50 tw:dark:border-gray-800 tw:dark:text-gray-300 tw:dark:has-checked:bg-brand-500/10">
                                <input type="radio"
                                       name="respuestas[{{ $pregunta->id_pregunta }}]"
                                       value="{{ $r->id_respuesta }}"
                                       class="tw:shrink-0 tw:accent-brand-500"
                                       required>
                                <span>{{ $r->respuesta }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>

        <div class="tw:mt-6 tw:flex tw:justify-end">
            <x-panel.boton type="submit">Guardar y continuar <i class="fa fa-arrow-right"></i></x-panel.boton>
        </div>

    </form>

</div>
@endsection
