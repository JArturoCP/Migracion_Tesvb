<x-panel.modal id="myModal" titulo="Agregar producto esperado" sin-relleno>
    <form method="POST" action="{{ route('plan-productos.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="tw-modal-cuerpo">
            @includeIf('partials.errors')
            <x-panel.textarea etiqueta="Producto esperado" name="descripcion" id="producto_descripcion" rows="4"
                              placeholder="Producto esperado" :error="$errors->first('descripcion')">{{ old('descripcion') }}</x-panel.textarea>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
