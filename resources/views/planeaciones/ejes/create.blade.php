<x-panel.modal id="modal-eje" titulo="Nuevo eje" sin-relleno>
    <form method="POST" action="{{ route('ejes.store') }}">
        @csrf
        <input type="hidden" name="_modal" value="modal-eje">
        @php $esteModal = old('_modal') === 'modal-eje'; @endphp
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Nombre del eje" name="descripcion" id="eje_descripcion" required
                           :value="$esteModal ? old('descripcion') : ''"
                           :error="$esteModal ? $errors->first('descripcion') : null" />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
