@extends('layouts.panel')
@section('title', 'Preguntas del examen')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <x-panel.encabezado titulo="Preguntas del examen" :migas="['Examen general de conocimientos' => route('admin_examen_conocimientos'), 'Exámenes' => route('admin.examenes_generales.index')]" />
    <div class="tw:-mt-4 tw:mb-6 tw:flex tw:flex-wrap tw:items-center tw:justify-between tw:gap-3">
        <p class="tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">
            Examen: <span class="tw:font-medium tw:text-gray-800 tw:dark:text-white/90">{{ $examen->nombre }}</span>. Revisa cada pregunta y sus opciones de respuesta por sección y módulo.
        </p>
        <x-panel.boton variante="secundario" tamano="sm" href="{{ route('admin.examenes_generales.index') }}"><i class="fa fa-arrow-left"></i> Regresar a exámenes</x-panel.boton>
    </div>

    @forelse($secciones as $s)
    <!-- SECCIÓN -->
    <x-panel.tarjeta :titulo="$s->nombre" class="tw:mb-6">
        <div class="tw:grid tw:grid-cols-1 tw:gap-6 tw:xl:grid-cols-2">

            @forelse($modulos->where('id_seccion', $s->id_seccion) as $m)
            <!-- MÓDULO -->
            <section class="tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                <h3 class="tw:flex tw:items-center tw:gap-2 tw:rounded-t-xl tw:border-b tw:border-gray-200 tw:bg-gray-50 tw:px-4 tw:py-3 tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:border-gray-800 tw:dark:bg-white/[0.03] tw:dark:text-white/90">
                    <i class="fa fa-book tw:text-brand-500" aria-hidden="true"></i>
                    {{ $m->nombre }}
                </h3>

                <ol class="tw:divide-y tw:divide-gray-200 tw:dark:divide-gray-800">
                    @forelse($preguntas->where('id_modulo', $m->id_modulo) as $p)
                    <!-- PREGUNTA -->
                    <li class="tw:p-4">
                        <div class="tw:flex tw:items-start tw:gap-3">
                            <div class="math-content tw:flex-1 tw:text-sm tw:text-gray-800 tw:dark:text-white/90">
                                <span class="tw:font-semibold">{{ $p->numero_pregunta }}.</span>
                                {!! $p->pregunta !!}
                            </div>
                            <div class="tw:flex tw:shrink-0 tw:gap-2">
                                <x-panel.boton variante="contorno-primario" tamano="sm" href="{{ route('admin.examen_general.pregunta.edit', $p->id_pregunta) }}" title="Editar pregunta" aria-label="Editar pregunta"><i class="fa fa-pencil"></i></x-panel.boton>
                                <x-panel.boton variante="contorno-peligro" tamano="sm" href="{{ route('admin.examen_general.pregunta.delete', $p->id_pregunta) }}" title="Eliminar pregunta" aria-label="Eliminar pregunta"
                                    onclick="return TNotify.confirmAction(event, this, '¿Eliminar pregunta?')"><i class="fa fa-trash"></i></x-panel.boton>
                            </div>
                        </div>

                        <!-- RESPUESTAS -->
                        <ul class="tw:mt-3 tw:space-y-2">
                            @foreach($p->respuestas as $r)
                            <li @class([
                                'tw:flex tw:items-center tw:gap-3 tw:rounded-lg tw:border tw:px-3 tw:py-2',
                                'tw:border-green-300 tw:bg-green-50 tw:dark:border-green-500/40 tw:dark:bg-green-500/10' => $r->es_correcta,
                                'tw:border-gray-200 tw:dark:border-gray-800' => ! $r->es_correcta,
                            ])>
                                <input type="radio"
                                       name="pregunta_{{ $p->id_pregunta }}"
                                       value="{{ $r->id_respuesta }}"
                                       {{ $r->es_correcta ? 'checked' : '' }}
                                       disabled
                                       class="tw:shrink-0"
                                       aria-label="Respuesta">
                                <span class="tw:flex-1 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">{{ $r->respuesta }}</span>
                                @if($r->es_correcta)
                                    <x-panel.badge tono="exito">Correcta</x-panel.badge>
                                @endif
                                <span class="tw:flex tw:shrink-0 tw:gap-2">
                                    <x-panel.boton variante="contorno-primario" tamano="sm" href="{{ route('admin.examen_general.respuesta.edit', $r->id_respuesta) }}" title="Editar respuesta" aria-label="Editar respuesta"><i class="fa fa-pencil"></i></x-panel.boton>
                                    <x-panel.boton variante="contorno-peligro" tamano="sm" href="{{ route('admin.examen_general.respuesta.delete', ['id_respuesta' => $r->id_respuesta,'id_examen_egel' => $p->id_examen_egel]) }}" title="Eliminar respuesta" aria-label="Eliminar respuesta"
                                        onclick="return TNotify.confirmAction(event, this, '¿Estás seguro de eliminar esta respuesta?')"><i class="fa fa-trash"></i></x-panel.boton>
                                </span>
                            </li>
                            @endforeach
                        </ul>
                    </li>
                    @empty
                    <li class="tw:p-4 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Este módulo aún no tiene preguntas.</li>
                    @endforelse
                </ol>
            </section>
            @empty
            <x-panel.vacio titulo="Sin módulos" mensaje="Esta sección aún no tiene módulos." />
            @endforelse

        </div>
    </x-panel.tarjeta>
    @empty
    <x-panel.tarjeta>
        <x-panel.vacio titulo="Sin preguntas" mensaje="Este examen aún no tiene secciones. Usa la carga rápida para agregar sus preguntas.">
            <x-panel.boton class="tw:mt-2" href="{{ route('admin.examen_general.rapido', $examen->id_examen_egel) }}"><i class="fa fa-bolt"></i> Carga rápida</x-panel.boton>
        </x-panel.vacio>
    </x-panel.tarjeta>
    @endforelse

<!-- MATHJAX -->
<script>
window.MathJax = {
    tex: {
        inlineMath: [['$', '$'], ['\\(', '\\)']],
        displayMath: [['\\[', '\\]']]
    }
};
</script>

<script async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(() => {
        // MathJax se carga en async: solo procesa cuando ya está listo.
        if (window.MathJax && typeof MathJax.typesetPromise === 'function') {
            MathJax.typesetPromise();
        }
    }, 300);
});
</script>

@if(isset($ver) && $ver == 'pregunta')
      @section('modal_editar_pregunta')
      @include('examen_gnral_con.admin.examenes.edit_pregunta')
      @show
@endif

@if(isset($ver) && $ver == 'respuesta')
      @section('modal_editar_respuesta')
      @include('examen_gnral_con.admin.examenes.edit_respuesta')
      @show
@endif

@include('partials.panel.validacion_envio')
</div>
@endsection
