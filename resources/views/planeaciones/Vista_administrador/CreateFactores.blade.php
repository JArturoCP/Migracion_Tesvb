@php $esteModal = old('_modal') === 'modal-factor'; @endphp
<x-panel.modal id="modal-factor" titulo="Agregar factor" sin-relleno>
    <form method="POST" action="{{ route('factores.store') }}">
        @csrf
        <input type="hidden" name="_modal" value="modal-factor">
        <div class="tw-modal-cuerpo tw:space-y-4">
            <x-panel.input etiqueta="Factor" name="desc_factor" id="factor_desc" required
                           :value="$esteModal ? old('desc_factor') : ''"
                           :error="$esteModal ? $errors->first('desc_factor') : null" />
            <x-panel.select etiqueta="Eje" name="ejes" id="factor_eje" required
                            :error="$esteModal ? $errors->first('ejes') : null">
                <option value="">Selecciona un eje</option>
                @foreach($ejes as $eje)
                    <option value="{{ $eje->id }}" @selected($esteModal && old('ejes') == $eje->id)>{{ $eje->descripcion }}</option>
                @endforeach
            </x-panel.select>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
