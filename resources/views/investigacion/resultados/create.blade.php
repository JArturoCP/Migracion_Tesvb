<x-panel.modal id="modal-resultado" titulo="Agregar dictamen" sin-relleno>
    <form method="POST" action="{{ route('investigacion-jd-resultado.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" value="create" name="mode">
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Descripción *" name="descripcion_r" id="descripcion_r" placeholder="Descripción…" required
                           :value="old('mode') == 'create' ? old('descripcion_r') : ''"
                           :error="old('mode') == 'create' && $errors->has('descripcion_r') ? 'El campo descripción es obligatorio' : null" />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
