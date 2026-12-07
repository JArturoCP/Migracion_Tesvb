<x-panel.modal id="preguntas" titulo="Crear nueva pregunta" sin-relleno>
    <form action="{{ route('preguntas-informe.store') }}" method="POST">
        @csrf
        <div class="tw-modal-cuerpo">
            <x-panel.input etiqueta="Descripción" name="descripcion" id="descripcion" required />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cerrar</x-panel.boton>
            <x-panel.boton type="submit">Crear</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
