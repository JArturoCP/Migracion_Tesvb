<x-panel.modal id="modal-edit-aspecto{{ $aspecto->id_aspecto }}" titulo="Editar aspecto" sin-relleno>
    <form method="POST" action="{{ route('investigacion-jd-aspecto.update', $aspecto->id_aspecto) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <input type="hidden" value="{{ $aspecto->id_aspecto }}" name="id_aspecto">
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Descripción *" name="descripcion_a" id="descripcion_a_{{ $aspecto->id_aspecto }}" required
                           :value="$aspecto->descripcion_a"
                           :error="old('id_aspecto') == $aspecto->id_aspecto && $errors->has('descripcion_a') ? 'El campo descripción es obligatorio' : null" />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
