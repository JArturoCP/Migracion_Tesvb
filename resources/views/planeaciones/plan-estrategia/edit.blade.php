@if(isset($planEstrategia))
    <x-panel.modal id="editModal{{ $planEstrategia->id_estrategia }}" titulo="Modificar estrategia" sin-relleno>
        <form method="POST" action="{{ route('plan-estrategias.update', $planEstrategia->id_estrategia) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="tw-modal-cuerpo">
                @includeIf('partials.errors')
                <x-panel.input etiqueta="Estrategia" name="estrategias" id="estrategia_{{ $planEstrategia->id_estrategia }}"
                               :value="$planEstrategia->estrategias" :error="$errors->first('estrategias')" />
            </div>
            <x-panel.modal-pie>
                <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
                <x-panel.boton type="submit">Guardar</x-panel.boton>
            </x-panel.modal-pie>
        </form>
    </x-panel.modal>
@endif
