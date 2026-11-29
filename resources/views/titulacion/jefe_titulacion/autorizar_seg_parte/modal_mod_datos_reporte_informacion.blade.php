

<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <h4>NO CUENTA: {{$dato_alumno->no_cuenta}} <br> NOMBRE DEL ESTUDIANTE: {{$dato_alumno->nombre_al}} {{$dato_alumno->apaterno}}  {{$dato_alumno->amaterno}}</h4>
    </div>
</div>
<input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="id_reg_dato_alum" name="id_reg_dato_alum"  value="{{ $dato_alumno->id_reg_dato_alum }}">
<input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="id_opcion_titulacion" name="id_opcion_titulacion"  value="{{ $dato_alumno->id_opcion_titulacion }}">
<input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="estado_archivo" name="estado_archivo"  value="{{ $estado_archivo }}">

<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">

        <div class="tw:mb-4">
            <div class="dropdown">
                <h2 for="hora">Selecciona  asesor interno</h2>
                <select name="presidente" id="presidente" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" >
                    <option  disabled selected hidden>Selecciona asesor interno</option>
                    @foreach($personales as $personal)
                        @if($dat_reg_fecha->asesor == $personal->id_personal)
                            <option value="{{$personal->id_personal}}" selected="selected" >{{$personal->nombre}}</option>
                        @else
                            <option value="{{$personal->id_personal}}"> {{$personal->nombre}}</option>
                        @endif
                    @endforeach
                </select>
                <br>
            </div>
        </div>
    </div>
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">

        <div class="tw:mb-4">
            <div class="dropdown">
                <h2 for="hora">Selecciona  revisor interno</h2>
                <select name="secretario" id="secretario" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" >
                    <option  disabled selected hidden>Selecciona revisor interno</option>
                    @foreach($personas as $personal)
                        @if($dat_reg_fecha->revisor == $personal->id_personal)
                            <option value="{{$personal->id_personal}}" selected="selected" >{{$personal->nombre}}</option>
                        @else
                            <option value="{{$personal->id_personal}}"> {{$personal->nombre}}</option>
                        @endif
                    @endforeach
                </select>
                <br>
            </div>
        </div>
    </div>
    @if($estado_archivo == 1)
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <div class="tw:mb-4">
                    <h2>Selecciona el PDF del documento</h2>
                    <input class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:dark:text-gray-400 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden"  id="file" name="file" type="file"   accept="application/pdf" required/>



                </div>
            </div>
        </div>
        @endif

</div>