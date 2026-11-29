<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <h4>NO CUENTA: {{$dato_alumno->cuenta}} <br> NOMBRE DEL ESTUDIANTE: {{$dato_alumno->nombre}} {{$dato_alumno->apaterno}}  {{$dato_alumno->amaterno}}</h4>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="id_descuento_alum" name="id_descuento_alum"  value="{{ $dato_alumno->id_descuento_alum }}">
    <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="fecha_anterior" name="fecha_anterior"  value="{{ $dato_alumno->fecha_entrego }}">

    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="dropdown">
            <label for="selectLugar_s">Tipos de descuentos</label>
            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_tipo_descuento" name="id_tipo_descuento"  required >
                <option disabled selected hidden>Selecciona una opción</option>
                @foreach($tipos_descuentos as $tipo_descuento)
                    @if($tipo_descuento->id_tipo_desc == $dato_alumno->id_tipo_desc)
                        <option value="{{$tipo_descuento->id_tipo_desc}}" selected="selected" >{{$tipo_descuento->tipo_desc}}</option>
                    @else
                        <option value="{{$tipo_descuento->id_tipo_desc}}"> {{$tipo_descuento->tipo_desc}}</option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <label for="selectLugar_s">Fecha de ultimo dia  de entrega de documentos</label>
            <input class="datepicker fecha_ultimo tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="text" id="fecha_ultimo" name="fecha_ultimo" data-flatpickr-date="d-m-Y" data-flatpickr-min-days="0" data-date-format="dd-mm-yyyy" value="{{ $dato_alumno->fecha_entrego }}">
        </div>

    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <label for="exampleInputEmail1">Telefono<b class="tw:text-red-600 tw:dark:text-red-400" style="font-size: 23px">*</b></label>
        <input type="tel" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="telefono"  name="telefono" value="{{ $dato_alumno->telefono }}" required>

    </div>
</div>

<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="dropdown">
            <label for="selectLugar_s">Selecciona Preparatoria</label>
            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_preparatoria" name="id_preparatoria"  required >
                <option disabled selected hidden>Selecciona una opción</option>
                @foreach($preparatorias as $preparatoria)
                    @if($preparatoria->id_preparatoria == $dato_alumno->id_preparatoria)
                        <option value="{{$preparatoria->id_preparatoria }}" selected="selected">{{$preparatoria->preparatoria}}  (( Entidad Federativa: {{ $preparatoria->nom_entidad }} ))</option>
                    @else
                        <option value="{{$preparatoria->id_preparatoria }}">{{$preparatoria->preparatoria}}  (( Entidad Federativa: {{ $preparatoria->nom_entidad }} ))</option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>
</div>
<script>

    $(document).ready(function() {
    });

</script>