@php
    // Se puede editar y eliminar mientras el protocolo está en captura (1) o con cambios solicitados (8).
    $puedeModificar = isset($protocolo) && ($protocolo->estado == 1 || $protocolo->estado == 8);
@endphp
<x-panel.modal id="modal-actividades-{{ $mes['mes'] }}" titulo="Actividades de {{ $mes['mes'] }}" tamano="xl">
    <x-panel.tabla compacta>
        <thead>
            <tr>
                <th class="tw:text-center">#</th>
                <th>Descripción</th>
                <th class="tw:text-center">Inicio</th>
                <th class="tw:text-center">Fin</th>
                <th class="tw:text-right">Monto</th>
                <th>Evidencia</th>
                <th class="tw:text-center">Colaboración</th>
                @if ($puedeModificar)
                    <th class="tw:text-right">Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($mes['actividades'] as $actividad)
                <tr>
                    <td class="tw:text-center">{{ $loop->iteration }}</td>
                    <td class="tw:min-w-56">{{ $actividad->descripcion }}</td>
                    <td class="tw:text-center tw:whitespace-nowrap">{{ $actividad->f_inicial }}</td>
                    <td class="tw:text-center tw:whitespace-nowrap">{{ $actividad->f_final }}</td>
                    <td class="tw:text-right tw:whitespace-nowrap">$ {{ number_format((float) $actividad->monto_solicitado) }}.00</td>
                    <td>{{ $actividad->etiqueta }}</td>
                    <td class="tw:text-center">
                        <x-panel.badge :tono="$actividad->colaboracion == 1 ? 'exito' : 'gris'">{{ $actividad->colaboracion == 1 ? 'Sí' : 'No' }}</x-panel.badge>
                    </td>
                    @if ($puedeModificar)
                        <td>
                            <div class="tw:flex tw:flex-nowrap tw:justify-end tw:gap-2">
                                <x-panel.boton variante="contorno-primario" tamano="sm"
                                               data-cambiar-modal="#modal-edit{{ $actividad->id_actividad }}">Editar</x-panel.boton>
                                <form action="{{ route('investigacion-g-actividad.destroy', $actividad->id_actividad) }}" method="POST" class="eliminar-actividad">
                                    @csrf
                                    @method('DELETE')
                                    <x-panel.boton type="submit" variante="contorno-peligro" tamano="sm">Eliminar</x-panel.boton>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </x-panel.tabla>
    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>

@if ($puedeModificar)
    @foreach ($mes['actividades'] as $actividad)
        @include('investigacion.actividades.edit')
    @endforeach
    @once
        @push('scripts')
            <script type="text/javascript">
                // "Editar" cierra la lista del mes y abre el modal de edición de esa actividad.
                $(document).on('click', '[data-cambiar-modal]', function () {
                    var destino = $(this).attr('data-cambiar-modal');
                    $(this).closest('[data-panel-modal]').modal('hide');
                    $(destino).modal('show');
                });
            </script>
        @endpush
    @endonce
@endif
