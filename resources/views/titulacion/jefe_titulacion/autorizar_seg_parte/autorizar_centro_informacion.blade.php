@extends('layouts.panel')
@section('title', 'Autorizar entrega de PDF')

@include('partials.panel.recursos_app', ['datatables' => true])
@include('partials.panel.formularios')

@section('content')
    <x-panel.encabezado titulo="Autorizar entrega de PDF" :migas="['Titulación' => null]" />

    <div class="tw:space-y-5">
        <x-panel.tarjeta titulo="Estudiantes para autorizar">
            @if (count($alumnos))
                <x-panel.tabla id="tabla_alumnos" compacta desplazable="Entregas pendientes de registro">
                    <thead>
                        <tr>
                            <th scope="col">No. de cuenta</th>
                            <th scope="col">Estudiante</th>
                            <th scope="col">Opción de titulación</th>
                            <th scope="col">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alumnos as $alumno)
                            <tr>
                                <td>{{ $alumno->no_cuenta }}</td>
                                <td>{{ $alumno->nombre_al }} {{ $alumno->apaterno }} {{ $alumno->amaterno }}</td>
                                <td>{{ $alumno->opcion_titulacion }}</td>
                                <td>
                                    <x-panel.boton variante="contorno-primario" tamano="sm"
                                        data-modal-remoto="#modal_agregar" data-contenedor="#registro-entrega-cuerpo"
                                        :data-url="url('/titulacion/mostrar_datos_alumno_informacion/'.$alumno->id_reg_dato_alum)">Registrar</x-panel.boton>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-panel.tabla>
            @else
                <x-panel.vacio titulo="Sin entregas pendientes de registro" />
            @endif
        </x-panel.tarjeta>

        <x-panel.tarjeta titulo="Entregas registradas por autorizar">
            @if (count($reg_titulacion))
                <x-panel.tabla id="tabla_titulacion" compacta desplazable="Entregas registradas">
                    <thead>
                        <tr>
                            <th scope="col">No. de cuenta</th>
                            <th scope="col">Estudiante</th>
                            <th scope="col">Opción de titulación</th>
                            <th scope="col">Asesor interno</th>
                            <th scope="col">Revisor interno</th>
                            <th scope="col">PDF</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reg_titulacion as $titulacion)
                            <tr>
                                <td>{{ $titulacion['no_cuenta'] }}</td>
                                <td>{{ $titulacion['nombre'] }}</td>
                                <td>{{ $titulacion['opcion_titulacion'] }}</td>
                                <td>{{ $titulacion['presidente'] }}</td>
                                <td>{{ $titulacion['secretario'] }}</td>
                                <td>
                                    @if ($titulacion['estado_archivo'] == 0)
                                        No requiere PDF
                                    @elseif ($titulacion['pdf_reporte_titulacion'])
                                        <x-panel.boton :href="url('/titulacion/'.$titulacion['pdf_reporte_titulacion'])"
                                            variante="secundario" tamano="sm" target="_blank" rel="noopener">Ver PDF</x-panel.boton>
                                    @else
                                        Sin PDF
                                    @endif
                                </td>
                                <td>
                                    @if ($titulacion['id_enviado_biblioteca'] == 0)
                                        <div class="tw:flex tw:flex-wrap tw:gap-2">
                                            <x-panel.boton variante="secundario" tamano="sm"
                                                data-modal-remoto="#modal_modificar_reporte" data-contenedor="#editar-entrega-cuerpo"
                                                :data-url="url('/titulacion/editar_reporte_titulacion/'.$titulacion['id_alumno'])">Editar</x-panel.boton>
                                            <x-panel.boton variante="contorno-primario" tamano="sm"
                                                data-modal-remoto="#modal_enviar_reporte" data-contenedor="#autorizar-entrega-cuerpo"
                                                :data-url="url('/titulacion/enviar_reporte_titulacion/'.$titulacion['id_alumno'])">Autorizar</x-panel.boton>
                                        </div>
                                    @else
                                        <x-panel.badge tono="exito">Autorizado</x-panel.badge>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-panel.tabla>
            @else
                <x-panel.vacio titulo="Sin entregas registradas por autorizar" />
            @endif
        </x-panel.tarjeta>
    </div>

    @php
        $modales = [
            ['modal_agregar', 'Registrar entrega', 'form_autorizacion', 'autorizar_estudiante', 'registro-entrega-cuerpo', 'Registrar'],
            ['modal_modificar_reporte', 'Editar entrega', 'form_modificacion_reporte', 'modificar_datos_estudiante', 'editar-entrega-cuerpo', 'Guardar cambios'],
            ['modal_enviar_reporte', 'Autorizar entrega', 'form_enviar_reporte', 'guardar_enviar_datos_estudiante_informacion', 'autorizar-entrega-cuerpo', 'Autorizar'],
        ];
    @endphp

    @foreach ($modales as [$modal, $titulo, $formulario, $ruta, $contenedor, $accion])
        <x-panel.modal :id="$modal" :titulo="$titulo" :aria-label="$titulo" tamano="lg" sin-relleno>
            <form id="{{ $formulario }}" action="{{ url('/titulacion/'.$ruta) }}" method="POST"
                enctype="multipart/form-data" data-panel-envio>
                @csrf
                <div id="{{ $contenedor }}" class="tw-modal-cuerpo"></div>
                <x-panel.modal-pie>
                    <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
                    <x-panel.boton type="submit">{{ $accion }}</x-panel.boton>
                </x-panel.modal-pie>
            </form>
        </x-panel.modal>
    @endforeach
@endsection

@push('scripts')
    @include('encuestas_satisfacion_cliente.partials.cargar_modal')
    <script>
        $(function () {
            $('#tabla_alumnos, #tabla_titulacion').each(function () {
                $(this).DataTable();
            });
        });
    </script>
@endpush
