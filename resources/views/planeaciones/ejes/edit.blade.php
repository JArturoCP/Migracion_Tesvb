@php
    $idModal = 'modal-edit-eje'.$eje->id;
    $esteModal = old('_modal') === $idModal;
@endphp
<x-panel.modal :id="$idModal" titulo="Editar eje" sin-relleno>
    <form method="POST" action="{{ route('ejes.update', $eje->id) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="_modal" value="{{ $idModal }}">
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Nombre del eje" name="descripcion" :id="'eje_descripcion'.$eje->id" required
                           :value="$esteModal ? old('descripcion') : $eje->descripcion"
                           :error="$esteModal ? $errors->first('descripcion') : null" />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
