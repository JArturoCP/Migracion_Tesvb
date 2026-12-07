@section('modal_examen_edit')

<!-- Modal para editar examen -->
<x-panel.modal id="modal_examen_edit" titulo="Editar examen" tamano="md" sin-relleno clase-cerrar="close">
    <form data-panel-envio action="{{ route('admin.examen_general.update',$examen->id_examen_egel) }}" method="POST">
        @csrf
        <div class="tw-modal-cuerpo tw:space-y-4">
            <x-panel.select etiqueta="Carrera" name="id_carrera" id="id_carrera_editar" data-panel-etiqueta="la carrera" required>
                @foreach($carreras as $c)
                    <option value="{{ $c->id_carrera }}" {{ $examen->id_carrera == $c->id_carrera ? 'selected' : '' }}>{{ $c->nombre }}</option>
                @endforeach
            </x-panel.select>

            <x-panel.input etiqueta="Nombre del examen" name="nombre" id="nombre_editar" data-panel-etiqueta="el nombre del examen" maxlength="255" value="{{ $examen->nombre }}" placeholder="Ingresa el nombre del examen" required />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit"><i class="fa fa-floppy-o"></i> Actualizar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>

<script>
  $(document).ready(function(){

    $("#modal_examen_edit").modal("show");

  });

</script>

@include('partials.panel.validacion_envio')
@endsection
