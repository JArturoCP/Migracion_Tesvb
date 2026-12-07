<x-panel.modal id="modal-edit-valor{{ $valor->id_valor }}" titulo="Editar métrica" sin-relleno>
    <form method="POST" action="{{ route('investigacion-jd-valor.update', $valor->id_valor) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <input type="hidden" value="{{ $valor->id_valor }}" name="id_valor">
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Descripción *" name="descripcion_v" id="descripcion_v_{{ $valor->id_valor }}" required
                           :value="$valor->descripcion_v"
                           :error="old('id_valor') == $valor->id_valor && $errors->has('descripcion_v') ? 'El campo descripción es obligatorio' : null" />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
