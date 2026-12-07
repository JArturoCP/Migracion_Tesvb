@php
    $idModal = 'modal-edit-factor'.$factor->id_factor;
    $esteModal = old('_modal') === $idModal;
    $ejeActual = $esteModal ? old('id_eje') : $factor->id_eje;
@endphp
<x-panel.modal :id="$idModal" titulo="Editar factor" sin-relleno>
    <form method="POST" action="{{ route('factores.update', $factor->id_factor) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="_modal" value="{{ $idModal }}">
        <div class="tw-modal-cuerpo tw:space-y-4">
            <x-panel.input etiqueta="Factor" name="desc_factor" :id="'factor_desc'.$factor->id_factor" required
                           :value="$esteModal ? old('desc_factor') : $factor->desc_factor"
                           :error="$esteModal ? $errors->first('desc_factor') : null" />
            <x-panel.select etiqueta="Eje" name="id_eje" :id="'factor_eje'.$factor->id_factor" required
                            :error="$esteModal ? $errors->first('id_eje') : null">
                <option value="">Selecciona un eje</option>
                @foreach($ejes as $eje)
                    <option value="{{ $eje->id }}" @selected($ejeActual == $eje->id)>{{ $eje->descripcion }}</option>
                @endforeach
            </x-panel.select>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
