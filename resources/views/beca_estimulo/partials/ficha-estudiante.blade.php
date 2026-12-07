@php
    $nombre = implode(' ', array_filter(
        [$estudiante->nombre, $estudiante->apaterno, $estudiante->amaterno],
        fn ($parte) => trim((string) $parte) !== '',
    ));
    $programa = $estudiante->carrera;
    $tema = app(\App\Services\TemaCarreraResolver::class)->paraCarrera($estudiante->id_carrera, $programa);
    if ($tema['matched']) {
        $programa = $tema['name'];
    }

    $campos = [
        ['Nombre del estudiante', $nombre, true],
        ['Número de cuenta', $estudiante->cuenta, false],
        ['Programa de estudios', $programa, true],
    ];

    if ($solicitud !== null) {
        $ordinales = [
            'primero' => 'Primero', 'segundo' => 'Segundo', 'tercero' => 'Tercero', 'cuarto' => 'Cuarto',
            'quinto' => 'Quinto', 'sexto' => 'Sexto', 'septimo' => 'Séptimo', 'octavo' => 'Octavo',
            'noveno' => 'Noveno', 'decimo' => 'Décimo', 'undecimo' => 'Undécimo', 'duodecimo' => 'Duodécimo',
        ];
        $semestre = $solicitud->semestre;
        $claveSemestre = \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii(trim((string) $semestre)));
        $campos[] = ['Semestre', $ordinales[$claveSemestre] ?? $semestre, false];
    }

    $campos[] = ['CURP', $estudiante->curp_al, $solicitud !== null];

    if ($solicitud !== null) {
        $campos[] = ['Promedio', $solicitud->promedio, false];
    }
@endphp

<section aria-labelledby="beca-datos-estudiante">
    <x-panel.tarjeta sin-relleno data-acento-carrera>
        <header class="tw:flex tw:items-center tw:gap-3 tw:border-b tw:border-gray-200 tw:px-4 tw:py-4 tw:sm:px-6 tw:dark:border-gray-700">
            <span class="tw:flex tw:size-10 tw:shrink-0 tw:items-center tw:justify-center tw:rounded-xl tw:bg-brand-50 tw:dark:bg-brand-500/15">
                @include('partials.panel.iconos.identificacion')
            </span>
            <div>
                <h3 id="beca-datos-estudiante" class="tw:text-base tw:font-semibold tw:text-gray-900 tw:dark:text-gray-100">
                    Datos del estudiante
                </h3>
                <p class="tw:mt-0.5 tw:text-sm tw:text-gray-600 tw:dark:text-gray-300">Información académica de tu solicitud</p>
            </div>
        </header>

        <dl class="tw:grid tw:gap-x-6 tw:gap-y-4 tw:px-4 tw:py-4 tw:sm:px-6 tw:md:grid-cols-2 tw:xl:grid-cols-3">
            @foreach ($campos as [$etiqueta, $valor, $amplio])
                <div @class(['tw:min-w-0', 'tw:xl:col-span-2' => $amplio])>
                    <dt class="tw:text-sm tw:text-gray-600 tw:dark:text-gray-300">{{ $etiqueta }}</dt>
                    <dd class="tw:mt-0.5 tw:font-medium tw:wrap-break-word tw:text-gray-900 tw:dark:text-gray-100">
                        {{ trim((string) $valor) !== '' ? $valor : 'Sin dato' }}
                    </dd>
                </div>
            @endforeach
        </dl>
    </x-panel.tarjeta>
</section>