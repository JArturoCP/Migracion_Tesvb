@php
    $urlEvaluacion = collect($accesosAlumno)->firstWhere('titulo', 'Evaluación docente')['url'] ?? null;
    $avisoBreve = count($novedades) === 1 && !$urlEvaluacion
        && !isset($novedades[0]['detalle']) && !isset($novedades[0]['url'])
        && mb_strlen($novedades[0]['titulo']) <= 100;
@endphp
{{--
    Novedades y pendientes del alumno (se conservan tal cual; las arma HomeController2): aviso institucional (session('men')),
    adeudos por departamento y encuestas pendientes con su enlace. $novedades: lista de ['tipo', 'titulo', 'detalle'?, 'url'?].
--}}
<section @class(['td-card', 'td-novedad-breve' => $avisoBreve])
         aria-labelledby="estudiante-novedades" data-panel-bloque="novedades">
    <h2 id="estudiante-novedades" class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Novedades y pendientes</h2>

    @if(!$estudiante['contexto'])
        <x-panel.vacio class="tw:mt-2" role="status" mensaje="Los datos del periodo no están disponibles." />
    @elseif(!$novedades && !$urlEvaluacion)
        <p class="tw:mt-2 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">No hay novedades ni pendientes para mostrar.</p>
    @elseif($novedades)
        <ul class="tw:mt-2 tw:divide-y tw:divide-gray-100 tw:dark:divide-gray-800">
            @foreach($novedades as $novedad)
                <?php $pendiente = $novedad['tipo'] === 'Pendiente'; ?>
                <li class="tw:flex tw:flex-col tw:gap-1 tw:py-2 tw:sm:flex-row tw:sm:items-start tw:sm:gap-4" data-panel-novedad>
                    <span class="tw:inline-flex tw:w-fit tw:shrink-0 tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium {{ $pendiente ? 'tw:bg-amber-50 tw:text-amber-700 tw:dark:bg-amber-500/15 tw:dark:text-orange-400' : 'tw:bg-brand-50 tw:text-brand-600 tw:dark:bg-brand-500/15 tw:dark:text-brand-400' }}">{{ $novedad['tipo'] }}</span>
                    <div class="tw:min-w-0 tw:flex-1">
                        <p class="tw:text-sm tw:font-medium tw:break-words tw:text-gray-800 tw:dark:text-white/90">{{ $novedad['titulo'] }}</p>
                        @if(isset($novedad['detalle']))
                            <p class="tw:mt-0.5 tw:text-sm tw:break-words tw:text-gray-500 tw:dark:text-gray-400">{{ $novedad['detalle'] }}</p>
                        @endif
                        @if(isset($novedad['url']))
                            <a href="{{ $novedad['url'] }}" class="tw:mt-1 tw:inline-flex tw:min-h-11 tw:items-center tw:text-sm tw:font-medium tw:text-brand-500 tw:underline tw:hover:text-brand-600 tw:dark:text-brand-400">Abrir {{ $novedad['titulo'] }}</a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
    @if($urlEvaluacion)
        <a class="td-link" href="{{ $urlEvaluacion }}" data-panel-acceso>Iniciar evaluación docente</a>
    @endif
</section>
