{{--
    Gráfica de barras HORIZONTALES (mismo estilo que panel/dashboard/barras, para nombres largos como materias).
    $titulo, $subtitulo, $serie, $categorias (array de textos completos), $valores (array de números), $maximo (opcional, tope
    del eje, p. ej. 100). El nombre completo va a la izquierda en varias líneas: sin texto girado, cortado ni scroll horizontal.
    $vacio (opcional): mensaje si no hay valores.
--}}
<div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:px-5 tw:pt-5 tw:pb-3 tw:sm:px-6 tw:sm:pt-6 tw:dark:border-gray-800 tw:dark:bg-white/3" data-panel-bloque="barras-h">
    <h3 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">{{ $titulo }}</h3>
    <p class="tw:mt-1 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">{{ $subtitulo }}</p>

    @if(count($valores) > 0)
        <div class="tw:mt-2 tw:min-w-0"
             data-grafica="barras-h"
             data-datos="{{ json_encode(['serie' => $serie, 'categorias' => array_values($categorias), 'valores' => array_values($valores)] + (isset($maximo) ? ['maximo' => $maximo] : [])) }}"></div>
    @else
        <x-panel.vacio class="tw:mt-6 tw:mb-3" :mensaje="$vacio ?? 'Sin datos para mostrar.'" />
    @endif
</div>
