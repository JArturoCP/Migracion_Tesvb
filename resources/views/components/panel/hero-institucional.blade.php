{{--
    Encabezado institucional del dashboard (con los colores del logo del TESVB). Lo usan los 13 dashboards (personal,
    alumno y profesor de inglés) a través de panel/dashboard/encabezado.

    - Tarjeta neutra (blanca / gris oscuro de las tarjetas), barra vertical guinda de 4 px a la izquierda y ondas
      guinda y dorado detrás del contenido (decorativas, aria-hidden).
    - Saludo según la hora y fecha de hoy en español (zona horaria del TESVB), "Hola, Nombre" en una línea, la
      identidad debajo y los datos en columnas separadas por líneas finas (en móvil, uno debajo de otro).
    - Logo completo del TESVB a la derecha (oculto en móvil); en modo oscuro, su versión -oscuro (logo-oscuro).

    <x-panel.hero-institucional titulo-id="consultas-saludo" nombre="PAOLA FLORES ROJAS" identidad="PLANEACIÓN Y CONSULTAS"
        :meta="['Cargo' => 'DIRECTOR GENERAL', 'Periodo seleccionado' => 'AGOSTO 2026-ENERO 2027']" :logo="asset('img/TESVB.png')" :logo-oscuro="asset('img/TESVB-oscuro.png')" />

    meta: [etiqueta => valor]; los valores null no se muestran. Los textos en mayúsculas de la base se muestran en
    formato normal solo al pintarlos (el dato no cambia).
--}}
@props(['tituloId' => 'panel-hero-saludo', 'nombre' => null, 'identidad' => null, 'meta' => [], 'logo' => null, 'logoOscuro' => null])
<?php
    $ahora = now('America/Mexico_City')->locale('es');
    $saludoHora = $ahora->hour < 12 ? 'Buenos días' : ($ahora->hour < 20 ? 'Buenas tardes' : 'Buenas noches');
    $fechaHoy = $ahora->isoFormat('dddd D [de] MMMM');

    // "PLANEACIÓN Y CONSULTAS" → "Planeación y consultas"
    $oracion = function (?string $texto): ?string {
        $texto = trim((string) $texto);
        if ($texto === '') {
            return null;
        }
        $texto = mb_strtolower($texto, 'UTF-8');

        return mb_strtoupper(mb_substr($texto, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($texto, 1, null, 'UTF-8');
    };
    // "DIRECTOR GENERAL" → "Director General"; las palabras cortas (de, y, en…) quedan en minúscula.
    $propio = function (?string $texto): ?string {
        $texto = trim((string) $texto);
        if ($texto === '') {
            return null;
        }
        $palabras = explode(' ', mb_convert_case($texto, MB_CASE_TITLE, 'UTF-8'));
        foreach ($palabras as $i => $p) {
            if ($i > 0 && in_array(mb_strtolower($p, 'UTF-8'), ['de', 'del', 'la', 'las', 'los', 'y', 'e', 'en', 'a'], true)) {
                $palabras[$i] = mb_strtolower($p, 'UTF-8');
            }
        }

        return implode(' ', $palabras);
    };
    $nombreVisible = $nombre !== null && trim($nombre) !== '' ? mb_convert_case(trim($nombre), MB_CASE_TITLE, 'UTF-8') : null;
?>
<section class="tw:relative tw:isolate tw:overflow-hidden tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-700 tw:dark:bg-white/3"
         aria-labelledby="{{ $tituloId }}" data-panel-hero-institucional>
    {{-- Ondas (misma forma que el encabezado de siempre) con los colores del logo; detrás de todo el contenido. --}}
    <svg class="tw:pointer-events-none tw:absolute tw:inset-0 tw:-z-10 tw:h-full tw:w-full" aria-hidden="true" focusable="false" viewBox="0 0 1100 300" preserveAspectRatio="none">
        <path class="tw:fill-tesvb-dorado tw:opacity-14 tw:dark:opacity-16" d="M0 270C210 305 315 170 510 171c220 1 318 111 590-104v233H0Z"/>
        <path class="tw:fill-tesvb-guinda tw:opacity-10 tw:dark:opacity-35" d="M326 300c157-118 308-52 458-110C919 137 967 82 1100 29v271Z"/>
        <path class="tw:fill-none tw:stroke-tesvb-guinda tw:opacity-30 tw:dark:stroke-tesvb-dorado tw:dark:opacity-45" d="M0 267C210 302 315 165 510 166c220 1 318 111 590-104"/>
    </svg>
    {{-- Barra guinda de 4 px pegada al borde izquierdo (la tarjeta recorta sus esquinas). --}}
    <span class="tw:absolute tw:inset-y-0 tw:left-0 tw:w-1 tw:bg-tesvb-guinda tw:dark:bg-tesvb-guinda-claro" aria-hidden="true"></span>

    <div class="tw:flex tw:items-center tw:justify-between tw:gap-6 tw:p-5 tw:md:p-6">
        <div class="tw:min-w-0 tw:flex-1">
            <p class="tw:text-xs tw:text-gray-500 tw:dark:text-gray-400" data-panel-hero-fecha>{{ $saludoHora }} · {{ $fechaHoy }}</p>
            <h1 id="{{ $tituloId }}" class="tw:mt-1 tw:truncate tw:text-2xl tw:font-bold tw:text-gray-900 tw:dark:text-gray-50">
                {{ $nombreVisible ? 'Hola, ' . $nombreVisible : 'Te damos la bienvenida' }}
            </h1>
            @if($oracion($identidad))
                <p class="tw:mt-0.5 tw:text-[13px] tw:text-gray-500 tw:dark:text-gray-400" data-identidad-departamento>{{ $oracion($identidad) }}</p>
            @endif
            <dl class="tw:mt-4 tw:flex tw:flex-col tw:gap-3 tw:sm:flex-row tw:sm:flex-wrap tw:sm:gap-x-0 tw:sm:gap-y-3">
                @foreach($meta as $etiqueta => $valor)
                    @if($valor !== null && trim((string) $valor) !== '')
                        <div class="tw:min-w-0 tw:sm:border-l tw:sm:border-gray-200 tw:sm:px-5 tw:sm:first:border-l-0 tw:sm:first:pl-0 tw:dark:sm:border-gray-700">
                            <dt class="tw:text-xs tw:text-gray-500 tw:dark:text-gray-400">{{ $etiqueta }}</dt>
                            <dd class="tw:mt-0.5 tw:text-sm tw:font-semibold tw:text-gray-900 tw:dark:text-gray-50">{{ $propio($valor) }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>
        </div>
        @if($logo)
            {{-- Claro: logo original. Oscuro: su versión -oscuro (mismo tamaño, sin recuadro); cambia al instante con la clase .dark. --}}
            <img src="{{ $logo }}" alt="Logo TESVB" width="146" height="72" decoding="async"
                 class="tw:hidden tw:h-12 tw:w-auto tw:shrink-0 tw:md:block tw:lg:h-18 {{ $logoOscuro ? 'tw:dark:hidden' : '' }}">
            @if($logoOscuro)
                <img src="{{ $logoOscuro }}" alt="Logo TESVB" width="146" height="72" decoding="async"
                     class="tw:hidden tw:h-12 tw:w-auto tw:shrink-0 tw:lg:h-18 tw:dark:md:block">
            @endif
        @endif
    </div>
</section>
