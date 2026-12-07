<x-panel.modal id="modal-edit-resultado{{ $resultado->id_resultado }}" titulo="Editar dictamen" sin-relleno>
    <form method="POST" action="{{ route('investigacion-jd-resultado.update', $resultado->id_resultado) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <input type="hidden" value="{{ $resultado->id_resultado }}" name="id_resultado">
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Descripción *" name="descripcion_r" id="descripcion_r_{{ $resultado->id_resultado }}" required
                           :value="$resultado->descripcion_r"
                           :error="old('id_resultado') == $resultado->id_resultado && $errors->has('descripcion_r') ? 'El campo descripción es obligatorio' : null" />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
