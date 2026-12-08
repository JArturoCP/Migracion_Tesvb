@extends('layouts.panel')
@section('title', 'Autorización de becas')
@include('partials.panel.recursos_app', ['datatables' => true])

@section('content')
    @php
        $pendientes = count($autorizar_escolares);
        $bandejas = [
            ['panel' => 'uno', 'tabla' => 'autorizar_escolares', 'etiqueta' => 'Pendientes · S. de S. E. ('.$pendientes.')', 'filas' => $autorizar_escolares, 'vacio' => 'No hay solicitudes pendientes de Servicios Escolares.'],
            ['panel' => 'dos', 'tabla' => 'rechazados_escolares', 'etiqueta' => 'Rechazadas · S. de S. E.', 'filas' => $rechazados_escolares, 'vacio' => 'No hay solicitudes rechazadas por Servicios Escolares.'],
            ['panel' => 'tres', 'tabla' => 'autorizar_profesionales', 'etiqueta' => 'Pendientes · S. de E. P.', 'filas' => $autorizar_profesionales, 'vacio' => 'No hay solicitudes pendientes en esta etapa.'],
            ['panel' => 'cuatro', 'tabla' => 'rechazados_profesionales', 'etiqueta' => 'Rechazadas · S. de E. P.', 'filas' => $rechazados_profesionales, 'vacio' => 'No hay solicitudes rechazadas en esta etapa.'],
            ['panel' => 'cinco', 'tabla' => 'autorizados_profesionales', 'etiqueta' => 'Autorizadas · S. de E. P.', 'filas' => $autorizados_profesionales, 'vacio' => 'Aún no hay solicitudes con autorización final.'],
        ];
        $estados = [
            1 => ['Madre de familia', 'advertencia'],
            2 => ['Condición de discapacidad', 'advertencia'],
            3 => ['Normal', 'gris'],
        ];
        $foco = 'tw:focus-visible:outline-2 tw:focus-visible:-outline-offset-2 tw:focus-visible:outline-blue-600 tw:dark:focus-visible:outline-blue-400';
    @endphp

    <section id="beca-escolares" data-bandejas-beca data-etiqueta-pestanas="Bandejas de solicitudes" aria-label="Autorización de becas" class="tw:min-w-0 tw:space-y-6">
        <header>
            <x-panel.encabezado titulo="Autorización de becas" :migas="['Beca Estímulo' => null, 'Servicios Escolares' => null]" class="tw:mb-2!" />
            <p class="tw:max-w-2xl tw:text-sm tw:text-gray-600 tw:dark:text-gray-300">
                Revisa las solicitudes de estímulo al desempeño escolar y consulta el resultado de cada etapa.
            </p>
        </header>

        @if (session('mensaje_auto'))
            <x-panel.alerta tipo="exito" titulo="Resultado de la validación automática">
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-between tw:gap-2">
                    <p>{{ session('mensaje_auto') }}</p>
                    <x-panel.boton variante="secundario" tamano="sm" data-dismiss="alert" :class="$foco">
                        Cerrar
                    </x-panel.boton>
                </div>
            </x-panel.alerta>
        @endif

        @if ($pendientes > 0)
            <x-panel.alerta tipo="advertencia" titulo="Validación automática por convocatoria" role="group">
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-between tw:gap-3">
                    <p class="tw:max-w-xl">
                        Los criterios de la convocatoria enero–julio 2026 se aplicarán a todas las solicitudes pendientes de Servicios Escolares.
                    </p>
                    <form method="POST" action="{{ url('/beca_estimulo/escolares/auto_verificar') }}"
                        data-confirmacion="¿Validar automáticamente las {{ $pendientes }} solicitudes pendientes según la convocatoria? Esta acción no se puede deshacer.">
                        @csrf
                        <x-panel.boton type="submit" variante="secundario" :class="$foco" disabled>
                            <span class="fa fa-bolt" aria-hidden="true"></span>
                            Validar automáticamente ({{ $pendientes }})
                        </x-panel.boton>
                    </form>
                </div>
            </x-panel.alerta>
        @endif

        <div>
            <x-panel.pestanas :items="array_map(fn ($bandeja) => [
                'id' => 'beca-pestana-'.$bandeja['panel'],
                'etiqueta' => $bandeja['etiqueta'],
                'destino' => '#'.$bandeja['panel'],
                'activa' => $bandeja['panel'] === 'uno',
            ], $bandejas)" class="tw:mb-4! tw:[&_.tw-pestanas]:flex-wrap" />

            <p class="tw:mb-2 tw:text-sm tw:text-gray-600 tw:lg:hidden tw:dark:text-gray-300">
                Desliza la tabla para ver más columnas.
            </p>

            <div class="tab-content">
                @foreach ($bandejas as $bandeja)
                    @php
                        $esPendienteEscolar = $bandeja['panel'] === 'uno';
                        $esRechazadaEscolar = $bandeja['panel'] === 'dos';
                    @endphp

                    <div id="{{ $bandeja['panel'] }}" role="tabpanel" aria-labelledby="beca-pestana-{{ $bandeja['panel'] }}"
                        @class(['tab-pane tw:min-w-0', 'active' => $loop->first])>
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
                                    @if ($esPendienteEscolar)
                                        <th scope="col">Autorizar</th>
                                        <th scope="col">Rechazar</th>
                                    @elseif ($esRechazadaEscolar)
                                        <th scope="col">Motivo</th>
                                    @endif
                                    <th scope="col">Carrera</th>
                                    <th scope="col">CURP</th>
                                    <th scope="col">Correo</th>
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
                                        @if ($esPendienteEscolar)
                                            <td>
                                                <x-panel.boton variante="secundario" tamano="sm" :class="$foco"
                                                    aria-label="Autorizar solicitud de la cuenta {{ $solicitud->cuenta }}"
                                                    data-ruta-post="{{ url('/beca_estimulo/escolares/verificar_beca/'.$solicitud->id_autorizar.'/1') }}" onclick="TesvbPost.ir(this.dataset.rutaPost)">
                                                    <span class="fa fa-check-circle" aria-hidden="true"></span>
                                                    Autorizar
                                                </x-panel.boton>
                                            </td>
                                            <td>
                                                <x-panel.boton variante="contorno-peligro" tamano="sm"
                                                    class="{{ $foco }} tw:text-red-700! tw:dark:text-red-300!"
                                                    aria-label="Rechazar solicitud de la cuenta {{ $solicitud->cuenta }}"
                                                    data-ruta-post="{{ url('/beca_estimulo/escolares/verificar_beca/'.$solicitud->id_autorizar.'/2') }}" onclick="TesvbPost.ir(this.dataset.rutaPost)">
                                                    <span class="fa fa-times-circle" aria-hidden="true"></span>
                                                    Rechazar
                                                </x-panel.boton>
                                            </td>
                                        @elseif ($esRechazadaEscolar)
                                            <td class="tw:min-w-48">No cumple requisitos de convocatoria</td>
                                        @endif
                                        <td class="tw:min-w-44">{{ $solicitud->carrera }}</td>
                                        <td class="tw:whitespace-nowrap">{{ $solicitud->curp_al }}</td>
                                        <td>{{ $solicitud->correo_al }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-panel.tabla>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@include('beca_estimulo.partials.bandejas')
