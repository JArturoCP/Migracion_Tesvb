<input type="hidden" name="id_reg_dato_alum" value="{{ $reg_alumno->id_reg_dato_alum }}">

<p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">
    Confirma la autorización de la entrega registrada para
    <strong>{{ $reg_alumno->nombre_al }} {{ $reg_alumno->apaterno }} {{ $reg_alumno->amaterno }}</strong>
    ({{ $reg_alumno->no_cuenta }}).
</p>
