<x-panel.modal id="preguntas_edit{{ $pregunta->id_pregunta }}" titulo="Editar pregunta" sin-relleno>
    <form action="{{ route('preguntas-informe.update', $pregunta->id_pregunta) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Descripción" name="descripcion" id="descripcion_{{ $pregunta->id_pregunta }}"
                           :value="$pregunta->descripcion" required />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
            <x-panel.boton type="submit">Actualizar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
