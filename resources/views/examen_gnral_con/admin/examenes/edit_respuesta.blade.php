@section('modal_editar_respuesta')

<!-- Modal para editar respuesta -->
<x-panel.modal id="modal_editar_respuesta" titulo="Editar respuesta de la pregunta {{ $respuesta->numero_pregunta }}" tamano="lg" sin-relleno clase-cerrar="close">
    <form data-panel-envio action="{{ route('admin.examen_general.respuesta.update', $respuesta->id_respuesta) }}" method="POST">
        @csrf
        <div class="tw-modal-cuerpo tw:space-y-4">
            <input type="hidden" name="id_examen_egel" value="{{ $respuesta->id_examen_egel }}">

            <x-panel.input etiqueta="Respuesta" name="respuesta" id="respuesta_editar" data-panel-etiqueta="el texto de la respuesta" value="{{ $respuesta->respuesta }}" placeholder="Escribe la respuesta aquí" required />

            <x-panel.select etiqueta="¿Es correcta?" name="es_correcta" id="es_correcta_editar" data-panel-etiqueta="si la respuesta es correcta" required>
                <option value="1" {{ $respuesta->es_correcta == 1 ? 'selected' : '' }}>Sí</option>
                <option value="0" {{ $respuesta->es_correcta == 0 ? 'selected' : '' }}>No</option>
            </x-panel.select>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit"><i class="fa fa-floppy-o"></i> Actualizar respuesta</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>

<script>
  $(document).ready(function(){

    $("#modal_editar_respuesta").modal("show");

  });

</script>

@include('partials.panel.validacion_envio')
@endsection
