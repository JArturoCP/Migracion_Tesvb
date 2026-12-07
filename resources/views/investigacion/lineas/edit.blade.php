@php $editando = old('id_linea') == $linea->id_linea; @endphp
<x-panel.modal id="modal_edit_lineas{{ $linea->id_linea }}" titulo="Editar línea" sin-relleno>
    <form method="POST" action="{{ route('investigacion-jd-linea.update', $linea->id_linea) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <input type="hidden" value="{{ $linea->id_linea }}" name="id_linea">
        <div class="tw-modal-cuerpo tw:space-y-4">
            <x-panel.input etiqueta="Clave de la línea *" name="clave_linea" id="clave_linea_{{ $linea->id_linea }}"
                           :value="$linea->clave_linea"
                           :error="$editando && $errors->has('clave_linea') ? 'El campo clave de la línea es obligatorio' : null" />
            <x-panel.input etiqueta="Descripción *" name="descripcion_l" id="descripcion_l_{{ $linea->id_linea }}"
                           :value="$linea->descripcion_l"
                           :error="$editando && $errors->has('descripcion_l') ? 'El campo descripción es obligatorio' : null" />
            <x-panel.select etiqueta="Carrera *" name="id_carrera" id="id_carrera_{{ $linea->id_linea }}"
                            :error="$editando && $errors->has('id_carrera') ? 'El campo carrera es obligatorio' : null">
                @unless($linea->carrera)
                    <option value="">Selecciona una carrera</option>
                @endunless
                @foreach($carreras as $carrera)
                    <option value="{{ $carrera->id_carrera }}" @selected($linea->id_carrera == $carrera->id_carrera)>{{ $carrera->nombre }}</option>
                @endforeach
            </x-panel.select>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
