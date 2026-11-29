@php
    $asesor = $dat_reg_fecha->asesor ?? null;
    $revisor = $dat_reg_fecha->revisor ?? null;
@endphp

<input type="hidden" name="id_reg_dato_alum" value="{{ $dato_alumno->id_reg_dato_alum }}">
<input type="hidden" name="id_opcion_titulacion" value="{{ $dato_alumno->id_opcion_titulacion }}">
<input type="hidden" name="estado_archivo" value="{{ $estado_archivo }}">

<div class="tw:space-y-4">
    <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">
        <strong>{{ $dato_alumno->nombre_al }} {{ $dato_alumno->apaterno }} {{ $dato_alumno->amaterno }}</strong>
        <span class="tw:block">No. de cuenta {{ $dato_alumno->no_cuenta }}</span>
    </p>
    <div class="tw:grid tw:gap-4 tw:sm:grid-cols-2">
        <x-panel.select :id="$prefijo.'-asesor'" name="presidente" etiqueta="Asesor interno" required>
            <option value="">Selecciona asesor interno</option>
            @foreach ($personales as $personal)
                <option value="{{ $personal->id_personal }}" @selected($asesor == $personal->id_personal)>{{ $personal->nombre }}</option>
            @endforeach
        </x-panel.select>

        <x-panel.select :id="$prefijo.'-revisor'" name="secretario" etiqueta="Revisor interno" required>
            <option value="">Selecciona revisor interno</option>
            @foreach ($personas as $personal)
                <option value="{{ $personal->id_personal }}" @selected($revisor == $personal->id_personal)>{{ $personal->nombre }}</option>
            @endforeach
        </x-panel.select>
    </div>

    @if ($estado_archivo == 1)
        <x-panel.input :id="$prefijo.'-pdf'" type="file" name="file" etiqueta="PDF del proyecto"
            accept="application/pdf" data-panel-archivo="pdf" required />
    @endif
</div>
