<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <h3> Folio del titulo:{{ $datos_folio->abreviatura_folio_titulo }}</h3>
        <input type="hidden" id="id_numero_titulo" name="id_numero_titulo" value="{{ $datos_folio->id_numero_titulo }}">
    </div>
</div>

<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="dropdown">
            <label for="exampleInputEmail1">Selecciona  tipo de titulación<b class="tw:text-red-600 tw:dark:text-red-400" style="font-size: 23px">*</b></label>
            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"placeholder="selecciona una Opcion" id="id_tipo_titulacion" name="id_tipo_titulacion" >
                <option disabled selected hidden>Selecciona una opción</option>
                @foreach($tipos_titulacion as $tipo_titulacion)

                        <option value="{{$tipo_titulacion->id_tipo_titulacion}}">{{$tipo_titulacion->tipo_titulacion}} </option>

                @endforeach
            </select>
        </div>

    </div>
</div>


<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="selecciona_alumno_integral" style="display: none">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="dropdown">
            <label for="id_decision">Selecciona estudiante</label>
            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" placeholder="selecciona una Opcion" id="id_alumno_integral" name="id_alumno_integral" value="" required>
                <option disabled selected hidden>Selecciona una opción</option>
                @foreach($estudiantes_integrales as $estudiante)
                    <option value="{{$estudiante->id_alumno}}">{{$estudiante->apaterno }} {{$estudiante->amaterno }} {{$estudiante->nombre_al }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="selecciona_alumno_anterior" style="display: none">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="dropdown">
            <label for="id_decision">Selecciona estudiante</label>
            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" placeholder="selecciona una Opcion" id="id_alumno_anterior" name="id_alumno_anterior" value="" required>
                <option disabled selected hidden>Selecciona una opción</option>
                @foreach($array_alumnos as $alumno)
                    <option value="{{ $alumno['id_alumno'] }}">{{ $alumno['nombre'] }} {{ $alumno['cuenta'] }} </option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <p><br></p>
</div>
<script>

    $(document).ready(function() {
        $("#id_tipo_titulacion").change(function(){
            //$("#aceptar").css("display", "inline");
           // $("#siguiente").css("display", "none");
            var id_tipo_titulacion = $( this ).val();
            if(id_tipo_titulacion == 1){
                $("#selecciona_alumno_integral").css("display", "inline");
                $("#selecciona_alumno_anterior").css("display", "none");
            }else{
                $("#selecciona_alumno_integral").css("display", "none");
                $("#selecciona_alumno_anterior").css("display", "inline");
            }




        });
    });
</script>