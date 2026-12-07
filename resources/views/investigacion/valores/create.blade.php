<x-panel.modal id="modal-valor" titulo="Agregar métrica" sin-relleno>
    <form method="POST" action="{{ route('investigacion-jd-valor.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" value="create" name="mode">
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Descripción *" name="descripcion_v" id="descripcion_v" placeholder="Descripción…" required
                           :value="old('mode') == 'create' ? old('descripcion_v') : ''"
                           :error="old('mode') == 'create' && $errors->has('descripcion_v') ? 'El campo descripción es obligatorio' : null" />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
