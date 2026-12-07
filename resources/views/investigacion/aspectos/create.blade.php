<x-panel.modal id="modal-aspecto" titulo="Agregar aspecto" sin-relleno>
    <form method="POST" action="{{ route('investigacion-jd-aspecto.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" value="create" name="mode">
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Descripción *" name="descripcion_a" id="descripcion_a" placeholder="Descripción…" required
                           :value="old('mode') == 'create' ? old('descripcion_a') : ''"
                           :error="old('mode') == 'create' && $errors->has('descripcion_a') ? 'El campo descripción es obligatorio' : null" />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
