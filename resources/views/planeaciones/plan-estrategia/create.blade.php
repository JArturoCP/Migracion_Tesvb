<x-panel.modal id="open_modal_estrategia" titulo="Agregar estrategia" sin-relleno>
    <form method="POST" action="{{ route('plan-estrategias.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="tw-modal-cuerpo">
            @includeIf('partials.errors')
            <x-panel.input etiqueta="Estrategia" name="estrategias" id="estrategia_nueva" placeholder="Estrategia"
                           :value="old('estrategias')" :error="$errors->first('estrategias')" />
            @if(session('CreaEstra'))
                <input type="hidden" name="id_temarzio" value="{{ $datos_materia_docente[0]->id_temario }}">
                <input type="hidden" name="id_unidad" value="{{ $subtema[0]->id_unidad }}">
                <input type="hidden" name="grupo" value="{{ $datos_materia_docente[0]->grupo }}">
            @endif
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
