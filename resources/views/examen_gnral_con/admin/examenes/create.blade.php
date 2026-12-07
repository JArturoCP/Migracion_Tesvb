@section('modal_examen_create')

<!-- Modal para crear examen -->
<x-panel.modal id="modal_examen_create" titulo="Nuevo examen" tamano="md" sin-relleno clase-cerrar="close">
    <form data-panel-envio action="{{ route('admin.examen_general.store') }}" method="POST">
        @csrf
        <div class="tw-modal-cuerpo tw:space-y-4">
            <x-panel.select etiqueta="Carrera" name="id_carrera" id="id_carrera_nuevo" data-panel-etiqueta="la carrera" required>
                @foreach($carreras as $c)
                    <option value="{{ $c->id_carrera }}">{{ $c->nombre }}</option>
                @endforeach
            </x-panel.select>

            <x-panel.input etiqueta="Nombre del examen" name="nombre" id="nombre_nuevo" data-panel-etiqueta="el nombre del examen" maxlength="255" placeholder="Ej. Examen final de matemáticas" required />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit"><i class="fa fa-floppy-o"></i> Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>

<script>
  $(document).ready(function(){

    $("#modal_examen_create").modal("show");

  });

</script>

@include('partials.panel.validacion_envio')
@endsection
