@extends('layouts.panel')
@section('title', 'Autorización académica de becas')
@include('partials.panel.recursos_app', ['datatables' => true])

@section('content')
    @php
        $puedeResolver = Session::get('id_unidad_admin') == 5;
        $bandejas = [
            ['panel' => 'uno', 'tabla' => 'autorizar_escolares', 'etiqueta' => 'Pendientes', 'filas' => $autorizar_profesionales, 'vacio' => 'No hay solicitudes pendientes de autorización académica.'],
            ['panel' => 'cuatro', 'tabla' => 'rechazados_profesionales', 'etiqueta' => 'Rechazadas', 'filas' => $rechazados_profesionales, 'vacio' => 'No hay solicitudes rechazadas en esta etapa.'],
            ['panel' => 'cinco', 'tabla' => 'autorizados_profesionales', 'etiqueta' => 'Autorizadas', 'filas' => $autorizados_profesionales, 'vacio' => 'Aún no hay solicitudes con autorización final.'],
        ];
        $pestanas = array_map(fn ($bandeja) => [
            'id' => 'beca-academico-pestana-'.$bandeja['panel'],
            'etiqueta' => $bandeja['etiqueta'],
            'destino' => '#'.$bandeja['panel'],
            'activa' => $bandeja['panel'] === 'uno',
        ], $bandejas);
        $pestanas[] = ['id' => 'beca-academico-pestana-seis', 'etiqueta' => 'Estudiantes vulnerables', 'destino' => '#seis'];
        $estados = [
            1 => ['Madre de familia', 'advertencia'],
            2 => ['Condición de discapacidad', 'advertencia'],
            3 => ['Normal', 'gris'],
        ];
        $foco = 'tw:focus-visible:outline-2 tw:focus-visible:-outline-offset-2 tw:focus-visible:outline-blue-600 tw:dark:focus-visible:outline-blue-400';
    @endphp

    <section id="beca-academico" data-bandejas-beca data-etiqueta-pestanas="Bandejas y estadísticas de solicitudes" aria-label="Autorización académica de becas" class="tw:min-w-0 tw:space-y-6">
        <header>
            <x-panel.encabezado titulo="Autorización académica de becas"
                :migas="['Beca Estímulo' => null, 'Subdirección de Estudios Profesionales' => null]" class="tw:mb-2!" />
            <p class="tw:max-w-2xl tw:text-sm tw:text-gray-600 tw:dark:text-gray-300">
                Consulta las solicitudes de estímulo al desempeño escolar por estado de revisión.
            </p>
        </header>

        <div>
            <x-panel.pestanas :items="$pestanas" class="tw:mb-4! tw:[&_.tw-pestanas]:flex-wrap" />

            <div class="tab-content">
                @foreach ($bandejas as $bandeja)
                    @php
                        $mostrarAcciones = $bandeja['panel'] === 'uno' && $puedeResolver;
                        $autorizadas = $bandeja['panel'] === 'cinco';
                    @endphp

                    <div id="{{ $bandeja['panel'] }}" role="tabpanel" aria-labelledby="beca-academico-pestana-{{ $bandeja['panel'] }}"
                        @class(['tab-pane tw:min-w-0 tw:space-y-4', 'active' => $loop->first])>
                        @if ($autorizadas)
                            <x-panel.tarjeta>
                                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-between tw:gap-3">
                                    <h3 class="tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Exportar solicitudes autorizadas</h3>
                                    <div class="tw:flex tw:flex-wrap tw:gap-2">
                                        <x-panel.boton :href="url('/solicitud/exportar_beca_cincuenta')" variante="secundario" :class="$foco"
                                            title="Exportar a Excel">Excel del 50 % de descuento</x-panel.boton>
                                        <x-panel.boton :href="url('/solicitud/exportar_beca_cien')" variante="secundario" :class="$foco"
                                            title="Exportar a Excel">Excel del 100 % de descuento</x-panel.boton>
                                    </div>
                                </div>
                            </x-panel.tarjeta>
                        @endif

                        <p class="tw:text-sm tw:text-gray-600 tw:lg:hidden tw:dark:text-gray-300">
                            Desliza la tabla para ver más columnas.
                        </p>

                        <x-panel.tabla :id="$bandeja['tabla']" :aria-label="$bandeja['etiqueta']"
                            :data-mensaje-vacio="$bandeja['vacio']" compacta class="tw:min-w-max">
                            <thead>
                                <tr>
                                    <th scope="col">Núm. de cuenta</th>
                                    <th scope="col">Nombre del estudiante</th>
                                    <th scope="col">Estado del estudiante</th>
                                    <th scope="col" class="tw:text-right">Descuento</th>
                                    <th scope="col" class="tw:text-right">Promedio</th>
                                    <th scope="col" class="tw:text-right">Semestre</th>
                                    @if ($mostrarAcciones)
                                        <th scope="col">Autorizar</th>
                                        <th scope="col">Rechazar</th>
                                    @elseif ($autorizadas)
                                        <th scope="col">Imprimir</th>
                                    @endif
                                    <th scope="col">Carrera</th>
                                    <th scope="col">CURP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bandeja['filas'] as $solicitud)
                                    @php
                                        [$estado, $tono] = $estados[$solicitud->id_estado ?? 0] ?? ['Sin información', 'gris'];
                                    @endphp
                                    <tr>
                                        <td class="tw:font-semibold tw:tabular-nums">{{ $solicitud->cuenta }}</td>
                                        <td class="tw:min-w-48">{{ $solicitud->nombre }} {{ $solicitud->apaterno }} {{ $solicitud->amaterno }}</td>
                                        <td><x-panel.badge :tono="$tono" class="tw:text-left">{{ $estado }}</x-panel.badge></td>
                                        <td class="tw:text-right tw:tabular-nums">{{ $solicitud->descuento }}</td>
                                        <td class="tw:text-right tw:tabular-nums">{{ $solicitud->promedio }}</td>
                                        <td class="tw:text-right tw:tabular-nums">{{ $solicitud->semestre }}</td>
                                        @if ($mostrarAcciones)
                                            <td>
                                                <x-panel.boton variante="secundario" tamano="sm" :class="$foco"
                                                    aria-label="Autorizar solicitud de la cuenta {{ $solicitud->cuenta }}"
                                                    data-ruta-post="{{ url('/beca_estimulo/escolares/verificar_beca_profesionales/'.$solicitud->id_autorizar.'/1') }}" onclick="TesvbPost.ir(this.dataset.rutaPost)">
                                                    <span class="fa fa-check-circle" aria-hidden="true"></span>
                                                    Autorizar
                                                </x-panel.boton>
                                            </td>
                                            <td>
                                                <x-panel.boton variante="contorno-peligro" tamano="sm"
                                                    class="{{ $foco }} tw:text-red-700! tw:dark:text-red-300!"
                                                    aria-label="Rechazar solicitud de la cuenta {{ $solicitud->cuenta }}"
                                                    data-ruta-post="{{ url('/beca_estimulo/escolares/verificar_beca_profesionales/'.$solicitud->id_autorizar.'/2') }}" onclick="TesvbPost.ir(this.dataset.rutaPost)">
                                                    <span class="fa fa-times-circle" aria-hidden="true"></span>
                                                    Rechazar
                                                </x-panel.boton>
                                            </td>
                                        @elseif ($autorizadas)
                                            <td>
                                                <x-panel.boton variante="secundario" tamano="sm" :class="$foco"
                                                    aria-label="Imprimir solicitud de la cuenta {{ $solicitud->cuenta }} (abre otra pestaña)"
                                                    :href="url('/beca_estimulo/academico_solicitud/'.$solicitud->id_autorizar)" target="_blank" rel="noopener">
                                                    Imprimir
                                                </x-panel.boton>
                                            </td>
                                        @endif
                                        <td class="tw:min-w-44">{{ $solicitud->carrera }}</td>
                                        <td class="tw:whitespace-nowrap">{{ $solicitud->curp_al }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-panel.tabla>
                    </div>
                @endforeach

                <div id="seis" role="tabpanel" tabindex="0" aria-labelledby="beca-academico-pestana-seis" class="tab-pane tw:max-w-2xl tw:space-y-4">
                    <div>
                        <h3 class="tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Estudiantes vulnerables con solicitud autorizada</h3>
                        <p class="tw:text-sm tw:text-gray-600 tw:dark:text-gray-300">Totales del periodo seleccionado.</p>
                    </div>
                    <x-panel.tabla data-sin-datatable aria-label="Estudiantes vulnerables con solicitud autorizada" compacta>
                        <thead>
                            <tr>
                                <th scope="col">Condición</th>
                                <th scope="col" class="tw:text-right">Estudiantes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Madre de familia</td>
                                <td class="tw:text-right tw:tabular-nums">{{ $total_madres }}</td>
                            </tr>
                            <tr>
                                <td>Condición de discapacidad</td>
                                <td class="tw:text-right tw:tabular-nums">{{ $total_discapacidad }}</td>
                            </tr>
                            <tr class="tw:font-semibold">
                                <td>Total de estudiantes</td>
                                <td class="tw:text-right tw:tabular-nums">{{ $total_madres + $total_discapacidad }}</td>
                            </tr>
                        </tbody>
                    </x-panel.tabla>
                </div>
            </div>
        </div>
    </section>
@endsection

@include('beca_estimulo.partials.bandejas')
