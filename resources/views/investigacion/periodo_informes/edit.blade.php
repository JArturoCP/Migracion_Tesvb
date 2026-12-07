@php $idPeriodo = $inv_periodo->id_periodo_envio_inf; @endphp
<x-panel.modal id="modal-edit-periodo{{ $idPeriodo }}" titulo="Editar fecha" tamano="lg" sin-relleno>
    <form method="POST" action="{{ route('periodos-informes.update', $idPeriodo) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <input type="hidden" value="{{ $idPeriodo }}" name="id_periodo_envio_inf">
        <div class="tw-modal-cuerpo tw:space-y-4">
            @if(old('id_periodo_envio_inf') == $idPeriodo)
                @include('investigacion.periodo_informes.errores')
            @endif
            <div class="tw:grid tw:gap-4 tw:sm:grid-cols-2">
                <x-panel.input etiqueta="Fecha de inicio" type="date" id="fecha_inicial_{{ $idPeriodo }}" name="fecha_inicial"
                               :value="$inv_periodo->fecha_inicio?->format('Y-m-d')" />
                <x-panel.input etiqueta="Fecha de fin" type="date" id="fecha_final_{{ $idPeriodo }}" name="fecha_final"
                               :value="$inv_periodo->fecha_fin?->format('Y-m-d')" />
            </div>
            <x-panel.textarea etiqueta="Observación" name="observacion_periodo" id="observacion_periodo_{{ $idPeriodo }}" rows="6">{{ $inv_periodo->observacion }}</x-panel.textarea>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
