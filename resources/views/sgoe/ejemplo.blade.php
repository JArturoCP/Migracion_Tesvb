@extends('layouts.panel')
@section('title', 'Documentación del SGOE')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
@php
    // Los procedimientos con clave numérica no se publican (igual que antes).
    $procedimientos = collect($pro_ver)->reject(fn ($p) => is_numeric($p->clave));
    $enlaceDocumento = 'tw:inline-flex tw:items-center tw:gap-1.5 tw:rounded-lg tw:px-2.5 tw:py-1 tw:text-sm tw:font-medium tw:text-brand-500 tw:hover:bg-brand-50 tw:hover:text-brand-600 tw:dark:text-brand-400 tw:dark:hover:bg-brand-500/15';
    $iconoDocumento = '<svg class="tw:fill-current" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42 9.3-9.29H14V3ZM5 5h6v2H5v12h12v-6h2v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg>';
@endphp
<div class="tw-pantalla" data-sgoe-documentacion>
    <x-panel.encabezado titulo="Documentación del SGOE" :migas="['SGOE' => url('/sgoe/inicio')]" />
    @include('sgoe.menu_sgoe')

    <x-panel.tarjeta titulo="Documentos autorizados"
        subtitulo="Consulta los procedimientos, formatos y la lista maestra vigentes del sistema de gestión.">
        <x-panel.pestanas :items="[
            ['etiqueta' => 'Procedimientos', 'destino' => '#uno', 'activa' => true],
            ['etiqueta' => 'Formatos', 'destino' => '#dos'],
            ['etiqueta' => 'Lista maestra', 'destino' => '#tres'],
        ]" />

        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active" id="uno">
                @if ($procedimientos->isEmpty())
                    <x-panel.vacio titulo="Sin procedimientos" mensaje="Aún no hay procedimientos publicados." />
                @else
                    <x-panel.tabla id="autorizar_escolares" compacta desplazable="Procedimientos del SGOE">
                        <thead>
                            <tr>
                                <th scope="col">Clave</th>
                                <th scope="col">Nombre del procedimiento</th>
                                <th scope="col">Archivo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($procedimientos as $proce_ver)
                                <tr>
                                    <td class="tw:whitespace-nowrap tw:font-medium">{{ $proce_ver->clave }}</td>
                                    <td>{{ $proce_ver->des_proceso }}</td>
                                    <td>
                                        @if ($proce_ver->url == '')
                                            <x-panel.badge tono="error">No hay documento</x-panel.badge>
                                        @else
                                            <a class="{{ $enlaceDocumento }}" target="_blank" rel="noopener" href="{{ asset($proce_ver->url) }}">{!! $iconoDocumento !!} Ver</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-panel.tabla>
                @endif
            </div>

            <div role="tabpanel" class="tab-pane" id="dos">
                @if (count($for_ver) === 0)
                    <x-panel.vacio titulo="Sin formatos" mensaje="Aún no hay formatos publicados." />
                @else
                    <x-panel.tabla id="rechazados_escolares" compacta desplazable="Formatos del SGOE">
                        <thead>
                            <tr>
                                <th scope="col">Clave</th>
                                <th scope="col">Nombre del formato</th>
                                <th scope="col">Archivo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($for_ver as $forma_ver)
                                <tr>
                                    <td class="tw:whitespace-nowrap tw:font-medium">{{ $forma_ver->clave }}</td>
                                    <td>{{ $forma_ver->des_formato }}</td>
                                    <td>
                                        @if ($forma_ver->url == '')
                                            <x-panel.badge tono="error">No hay documento</x-panel.badge>
                                        @else
                                            <a class="{{ $enlaceDocumento }}" target="_blank" rel="noopener" href="{{ asset($forma_ver->url) }}">{!! $iconoDocumento !!} Ver</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-panel.tabla>
                @endif
            </div>

            <div role="tabpanel" class="tab-pane" id="tres">
                <x-panel.tabla id="lista_maestra_sgoe" compacta>
                    <thead>
                        <tr>
                            <th scope="col">Nombre del documento</th>
                            <th scope="col">Archivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Lista Maestra de Documentos Autorizados</td>
                            <td><a class="{{ $enlaceDocumento }}" target="_blank" rel="noopener" href="http://177.244.44.86/SGOE/lista_sgoe.pdf">{!! $iconoDocumento !!} Ver</a></td>
                        </tr>
                    </tbody>
                </x-panel.tabla>
            </div>
        </div>
    </x-panel.tarjeta>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#autorizar_escolares').DataTable();
            $('#rechazados_escolares').DataTable();

            // /sgoe/documentacion#dos abre directamente la pestaña (enlaces del inicio del SGOE).
            var pestana = window.location.hash;
            if (/^#(uno|dos|tres)$/.test(pestana)) {
                $('[data-sgoe-documentacion] a[href="' + pestana + '"]').tab('show');
            }
        });
    </script>
</div>
@endsection
