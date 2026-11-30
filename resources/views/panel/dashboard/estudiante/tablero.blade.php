{{--
    Indicadores, gráficas, tablas y accesos del dashboard del ALUMNO. Datos: $tablero (App\Services\Panel\DatosAlumno, SOLO
    del alumno de la sesión y del periodo seleccionado; null si no se pudo calcular), $progreso (créditos complementarios,
    App\Services\Panel\ProgresoAcademico) y $accesosAlumno (App\View\Composers\PanelEstudianteComposer).
    Sin carga, sin calificaciones o sin tutor: estados vacíos (x-panel.vacio), nunca un error ni números inventados.
--}}
<?php
    $periodoTexto = $tablero['periodo'] ?? ($estudiante['periodo'] ?? 'Periodo seleccionado');
    $materias = $tablero['materias'] ?? [];
    $unidades = $tablero['unidades'] ?? null;
    $horario = $tablero['horario'] ?? ['periodo' => null, 'clases' => [], 'por_dia' => []];
    $diaHoy = \App\Services\Panel\DatosAlumno::diaDeHoy();
    $clasesHoy = array_values(array_filter($horario['clases'], fn ($c) => $c['dia'] === $diaHoy));
    $propio = fn (?string $t) => $t === null ? null : mb_convert_case(trim($t), MB_CASE_TITLE, 'UTF-8');
    $diaVisible = mb_convert_case($diaHoy, MB_CASE_TITLE, 'UTF-8');
    $tarjeta = 'tw:h-full tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:p-5 tw:sm:p-6 tw:dark:border-gray-800 tw:dark:bg-white/3';

    $complementarios = $progreso['complementarios'] ?? ['acreditados' => null, 'estado' => 'Por verificar'];
    $tutor = $tablero['tutor'] ?? null;
    $conCarga = count($materias) > 0;
    $conCalificaciones = array_values(array_filter($materias, fn ($m) => $m['promedio'] !== null));
    $sinCarga = 'Aún no tienes carga académica validada en este periodo.';
?>

{{-- Indicadores --}}
<div class="tw:col-span-12 tw:xl:col-span-6 tw:*:h-full" data-panel-dashboard="alumno">
    @include('panel.dashboard.metricas', ['metricas' => [
        ['clave' => 'materias', 'etiqueta' => 'Materias que cursas', 'icono' => 'documento',
         'valor' => $tablero === null ? null : count($materias), 'anterior' => null, 'periodo_anterior' => null,
         'nota' => $conCarga ? number_format($tablero['creditos']) . ' créditos inscritos' : null],
        ['clave' => 'promedio', 'etiqueta' => 'Promedio del periodo', 'icono' => 'aprobado', 'formato' => 'decimal',
         'valor' => $tablero['promedio'] ?? null, 'anterior' => null, 'periodo_anterior' => null,
         'nota' => $conCarga ? number_format($unidades['calificadas']) . ' de ' . number_format($unidades['total']) . ' unidades calificadas' : null],
        ['clave' => 'reprobadas', 'etiqueta' => 'Unidades reprobadas', 'icono' => 'tareas',
         'valor' => $conCarga ? $unidades['reprobadas'] : null, 'anterior' => null, 'periodo_anterior' => null,
         'nota' => $conCarga ? 'Calificación menor a 70' : null],
        ['clave' => 'complementarias', 'etiqueta' => 'Créditos complementarios', 'icono' => 'calendario', 'valor' => null, 'anterior' => null, 'periodo_anterior' => null,
         'texto' => $complementarios['acreditados'] !== null
            ? $complementarios['acreditados'] . ' de ' . ($progreso['requisito_complementario'] ?? $complementarios['acreditados']) . ' acreditados'
            : $complementarios['estado']],
        ['clave' => 'tutor', 'etiqueta' => 'Mi tutor', 'icono' => 'docentes', 'valor' => null, 'anterior' => null, 'periodo_anterior' => null,
         'texto' => $tablero === null ? 'Sin datos' : ($tutor ? $propio($tutor['nombre']) : 'Sin tutor asignado'),
         'nota' => $tutor && $tutor['grupo'] ? 'Grupo de tutoría ' . $tutor['grupo'] : null],
        ['clave' => 'hoy', 'etiqueta' => 'Clases hoy (' . $diaVisible . ')', 'icono' => 'reloj',
         'valor' => $tablero === null ? null : count($clasesHoy), 'anterior' => null, 'periodo_anterior' => null,
         'nota' => $tablero !== null ? number_format(count($horario['clases'])) . ' clases por semana' : null],
    ]])
</div>

{{-- Radial: avance de calificaciones del periodo --}}
<div class="tw:col-span-12 tw:xl:col-span-6 tw:*:h-full">
    @if($conCarga && $unidades['total'] > 0)
        @include('panel.dashboard.radial', [
            'titulo' => 'Avance de calificaciones',
            'subtitulo' => $periodoTexto,
            'porcentaje' => $unidades['porcentaje'],
            'texto' => number_format($unidades['calificadas']) . ' de ' . number_format($unidades['total']) . ' unidades de tus materias ya tienen calificación.',
            'detalle' => [
                ['etiqueta' => 'Calificadas', 'valor' => $unidades['calificadas']],
                ['etiqueta' => 'Aprobadas', 'valor' => $unidades['aprobadas']],
                ['etiqueta' => 'Reprobadas', 'valor' => $unidades['reprobadas']],
            ],
        ])
    @else
        <div class="{{ $tarjeta }}" data-panel-bloque="radial">
            <h3 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Avance de calificaciones</h3>
            <p class="tw:mt-1 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">{{ $periodoTexto }}</p>
            <x-panel.vacio class="tw:mt-6" :mensaje="$tablero === null ? 'No fue posible obtener tus indicadores.' : $sinCarga" />
        </div>
    @endif
</div>

{{-- Columna izquierda: promedio por materia y clases por día (barras horizontales, nombres completos) --}}
<div class="tw:col-span-12 tw:flex tw:flex-col tw:gap-4 tw:md:gap-6 tw:xl:col-span-6">
    @include('panel.dashboard.barras_horizontales', [
        'titulo' => 'Promedio por materia',
        'subtitulo' => $periodoTexto . ' · 0 si alguna unidad está reprobada',
        'serie' => 'Promedio',
        'categorias' => array_map($propio, array_column($conCalificaciones, 'materia')),
        'valores' => array_column($conCalificaciones, 'promedio'),
        'maximo' => 100,
        'vacio' => $conCarga ? 'Aún no tienes calificaciones en este periodo.' : $sinCarga,
    ])
    @include('panel.dashboard.barras_horizontales', [
        'titulo' => 'Clases por día',
        'subtitulo' => $horario['periodo'] ?? $periodoTexto,
        'serie' => 'Clases',
        'categorias' => array_map(fn ($d) => mb_convert_case($d, MB_CASE_TITLE, 'UTF-8'), array_keys($horario['por_dia'])),
        'valores' => count($horario['clases']) > 0 ? array_values($horario['por_dia']) : [],
        'vacio' => $tablero === null ? 'No fue posible obtener tu horario.' : 'No tienes horario en el periodo vigente.',
    ])
</div>

{{-- Calificaciones por unidad --}}
<div class="tw:col-span-12 tw:xl:col-span-6">
    @include('panel.dashboard.estudiante.unidades', ['vacio' => $sinCarga])
</div>

{{-- Tabla: mis materias --}}
<div class="tw:col-span-12">
    @if($conCarga)
        <?php
            $estado = fn ($m) => $m['reprobadas'] > 0
                ? ['insignia' => 'Unidad reprobada', 'tono' => 'rojo']
                : ($m['calificadas'] === 0 ? ['insignia' => 'Sin calificaciones', 'tono' => 'gris'] : ['insignia' => 'Al corriente', 'tono' => 'verde']);
            $urlCalificaciones = collect($accesosAlumno)->firstWhere('titulo', 'Calificaciones')['url'] ?? null;
        ?>
        @include('panel.dashboard.tabla', [
            'titulo' => 'Mis materias',
            'subtitulo' => $periodoTexto,
            'columnas' => ['Materia', 'Grupo', 'Unidades calificadas', 'Promedio', 'Estado'],
            'filas' => array_map(fn ($m) => [
                [$propio($m['materia']), $propio($m['curso']) . ' · ' . $m['creditos'] . ' créditos'],
                $m['grupo'],
                $m['calificadas'] . ' de ' . $m['unidades'],
                $m['promedio'] === null ? '—' : (string) $m['promedio'],
                $estado($m),
            ], $materias),
        ] + ($urlCalificaciones ? ['enlace' => ['texto' => 'Ver calificaciones', 'url' => $urlCalificaciones]] : []))
    @else
        <div class="{{ $tarjeta }}" data-panel-bloque="tabla">
            <h3 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Mis materias</h3>
            <p class="tw:mt-1 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">{{ $periodoTexto }}</p>
            <x-panel.vacio class="tw:mt-6" :mensaje="$tablero === null ? 'No fue posible obtener tus materias.' : $sinCarga" />
        </div>
    @endif
</div>

{{-- Tabla: clases de hoy (periodo vigente, como Mi horario) --}}
<div class="tw:col-span-12 tw:xl:col-span-6 tw:*:h-full">
    @if(count($clasesHoy) > 0)
        @include('panel.dashboard.tabla', [
            'titulo' => 'Mis clases de hoy',
            'subtitulo' => $diaVisible . ' · ' . ($horario['periodo'] ?? $periodoTexto),
            'columnas' => ['Hora', 'Materia', 'Aula'],
            'filas' => array_map(fn ($c) => [$c['hora'], $propio($c['materia']), $c['aula'] ?: '—'], $clasesHoy),
        ])
    @else
        <div class="{{ $tarjeta }}" data-panel-bloque="tabla">
            <h3 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Mis clases de hoy</h3>
            <p class="tw:mt-1 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">{{ $diaVisible }}{{ $horario['periodo'] ? ' · ' . $horario['periodo'] : '' }}</p>
            <x-panel.vacio class="tw:mt-6" :mensaje="$tablero === null ? 'No fue posible obtener tu horario.' : 'Hoy no tienes clases.'" />
        </div>
    @endif
</div>

{{-- Accesos rápidos (solo los que el sidebar le muestra al alumno) --}}
<div class="tw:col-span-12 tw:xl:col-span-6 tw:*:h-full">
    @if(count($accesosAlumno) > 0)
        @include('panel.dashboard.consultas.accesos', [
            'subtituloAccesos' => 'Tus módulos principales',
            'accesos' => $accesosAlumno,
        ])
    @else
        <div class="{{ $tarjeta }}" data-panel-bloque="accesos">
            <h3 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Accesos rápidos</h3>
            <x-panel.vacio class="tw:mt-6" mensaje="No hay accesos disponibles." />
        </div>
    @endif
</div>
