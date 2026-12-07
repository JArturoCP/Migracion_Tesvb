@if(isset($planProducto))
    <x-panel.modal id="editModal{{ $planProducto->id_producto }}" titulo="Modificar producto esperado" sin-relleno>
        <form method="POST" action="{{ route('plan-productos.update', $planProducto->id_producto) }}" enctype="multipart/form-data">
            @method('PATCH')
            @csrf
            <div class="tw-modal-cuerpo">
                @includeIf('partials.errors')
                <x-panel.textarea etiqueta="Producto esperado" name="descripcion" id="producto_descripcion_{{ $planProducto->id_producto }}"
                                  rows="8" :error="$errors->first('descripcion')">{{ $planProducto->descripcion }}</x-panel.textarea>
            </div>
            <x-panel.modal-pie>
                <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
                <x-panel.boton type="submit">Guardar</x-panel.boton>
            </x-panel.modal-pie>
        </form>
    </x-panel.modal>
@endif
