{{--
    Calificaciones por unidad (dashboard del alumno): cada materia con sus unidades U1…Un. Sin tabla ni scroll horizontal:
    el nombre completo arriba y las unidades debajo en casillas que se acomodan solas. Colores: guinda del logo (fijo, no cambia con el tema de la carrera) para
    aprobadas, rojo para menores a 70 y gris punteado para unidades sin calificar.
    Usa $materias, $periodoTexto, $tablero y $vacio de panel/dashboard/estudiante/tablero.
--}}
<div class="tw:h-full tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:p-5 tw:sm:p-6 tw:dark:border-gray-800 tw:dark:bg-white/3" data-panel-bloque="unidades">
    <h3 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Calificaciones por unidad</h3>
    <p class="tw:mt-1 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">{{ $periodoTexto }}</p>

    @if(count($materias) > 0)
        <ul class="tw:mt-4 tw:space-y-4">
            @foreach($materias as $m)
                <li data-panel-unidades>
                    <p class="tw:text-sm tw:font-medium tw:break-words tw:text-gray-800 tw:dark:text-white/90">{{ mb_convert_case($m['materia'], MB_CASE_TITLE, 'UTF-8') }}</p>
                    <ol class="tw:mt-2 tw:flex tw:flex-wrap tw:gap-1.5" aria-label="Unidades de {{ $m['materia'] }}">
                        @for($u = 1; $u <= $m['unidades']; $u++)
                            <?php $cal = $m['por_unidad'][$u] ?? null; ?>
                            <li class="tw:flex tw:h-11 tw:w-12 tw:flex-col tw:items-center tw:justify-center tw:rounded-lg tw:text-center tw:leading-tight
                                {{ $cal === null ? 'tw:border tw:border-dashed tw:border-gray-300 tw:text-gray-400 tw:dark:border-gray-700 tw:dark:text-gray-500'
                                    : ($cal < 70 ? 'tw:bg-red-50 tw:text-red-700 tw:ring-1 tw:ring-red-200 tw:dark:bg-red-500/15 tw:dark:text-red-400 tw:dark:ring-red-500/30'
                                    : 'tw:bg-tesvb-guinda/10 tw:text-tesvb-guinda tw:dark:bg-tesvb-guinda-claro/25 tw:dark:text-gray-50') }}"
                                title="U{{ $u }}: {{ $cal === null ? 'sin calificar' : $cal }}">
                                <span class="tw:text-[10px] tw:font-medium tw:opacity-80">U{{ $u }}</span>
                                <span class="tw:text-sm tw:font-semibold">{{ $cal ?? '—' }}</span>
                            </li>
                        @endfor
                    </ol>
                </li>
            @endforeach
        </ul>
        <p class="tw:mt-4 tw:flex tw:flex-wrap tw:gap-x-4 tw:gap-y-1 tw:text-xs tw:text-gray-500 tw:dark:text-gray-400" aria-hidden="true">
            <span class="tw:inline-flex tw:items-center tw:gap-1.5"><span class="tw:size-2.5 tw:rounded-sm tw:bg-tesvb-guinda tw:dark:bg-tesvb-guinda-claro"></span>Aprobada</span>
            <span class="tw:inline-flex tw:items-center tw:gap-1.5"><span class="tw:size-2.5 tw:rounded-sm tw:bg-red-500"></span>Menor a 70</span>
            <span class="tw:inline-flex tw:items-center tw:gap-1.5"><span class="tw:size-2.5 tw:rounded-sm tw:border tw:border-dashed tw:border-gray-400"></span>Sin calificar</span>
        </p>
    @else
        <x-panel.vacio class="tw:mt-6" :mensaje="$tablero === null ? 'No fue posible obtener tus calificaciones.' : $vacio" />
    @endif
</div>
