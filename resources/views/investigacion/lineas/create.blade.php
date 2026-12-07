@php $crear = old('mode') == 'create'; @endphp
<x-panel.modal id="modal_lineas" titulo="Agregar línea" sin-relleno>
    <form method="POST" action="{{ route('investigacion-jd-linea.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" value="create" name="mode">
        <div class="tw-modal-cuerpo tw:space-y-4">
            <x-panel.input etiqueta="Clave de la línea *" name="clave_linea" id="clave_linea" placeholder="Clave"
                           :value="$crear ? old('clave_linea') : ''"
                           :error="$crear && $errors->has('clave_linea') ? 'El campo clave de la línea es obligatorio' : null" />
            <x-panel.input etiqueta="Descripción *" name="descripcion_l" id="descripcion_l" placeholder="Descripción"
                           :value="$crear ? old('descripcion_l') : ''"
                           :error="$crear && $errors->has('descripcion_l') ? 'El campo descripción es obligatorio' : null" />
            <x-panel.select etiqueta="Carrera *" name="id_carrera" id="id_carrera"
                            :error="$crear && $errors->has('id_carrera') ? 'El campo carrera es obligatorio' : null">
                <option value="">Selecciona una carrera</option>
                @foreach($carreras as $carrera)
                    <option value="{{ $carrera->id_carrera }}" @selected($crear && old('id_carrera') == $carrera->id_carrera)>{{ $carrera->nombre }}</option>
                @endforeach
            </x-panel.select>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
