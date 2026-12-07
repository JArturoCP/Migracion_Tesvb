@section('modal_editar_pregunta')

<!-- Modal para editar pregunta -->
<x-panel.modal id="modal_editar_pregunta" titulo="Editar pregunta" tamano="lg" sin-relleno clase-cerrar="close">
    <form data-panel-envio action="{{ route('admin.examen_general.pregunta.update', $pregunta->id_pregunta) }}" method="POST">
        @csrf
        <div class="tw-modal-cuerpo tw:space-y-4">
            <input type="hidden" name="id_examen_egel" value="{{ $pregunta->id_examen_egel }}">

            <x-panel.textarea etiqueta="Pregunta" name="pregunta" id="pregunta_editar" data-panel-etiqueta="el texto de la pregunta" rows="4" placeholder="Escribe la pregunta aquí" required>{{ $pregunta->pregunta }}</x-panel.textarea>

            <div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:sm:grid-cols-3">
                <div class="tw:sm:col-span-2">
                    <x-panel.select etiqueta="Módulo" name="id_modulo" id="id_modulo_editar" data-panel-etiqueta="el módulo" required>
                        @foreach($modulos_pregunta as $m)
                            <option value="{{ $m->id_modulo }}" {{ $m->id_modulo == $pregunta->id_modulo ? 'selected' : '' }}>{{ $m->nombre }}</option>
                        @endforeach
                    </x-panel.select>
                </div>
                <x-panel.input etiqueta="Número" type="number" name="numero_pregunta" id="numero_pregunta_editar" data-panel-etiqueta="el número de pregunta" min="1" value="{{ $pregunta->numero_pregunta }}" required />
            </div>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit"><i class="fa fa-floppy-o"></i> Actualizar pregunta</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>

<script>
  $(document).ready(function(){

    $("#modal_editar_pregunta").modal("show");

  });

</script>

@include('partials.panel.validacion_envio')
@endsection
