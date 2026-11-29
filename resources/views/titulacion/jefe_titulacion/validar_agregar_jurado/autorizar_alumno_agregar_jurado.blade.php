
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <h4>NO CUENTA: {{$alumno->no_cuenta}} <br> NOMBRE DEL ESTUDIANTE: {{$alumno->nombre_al}} {{$alumno->apaterno}}  {{$alumno->amaterno}}</h4>
    </div>
</div>
<input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="id_fecha_jurado_alumn" name="id_fecha_jurado_alumn"  value="{{ $alumno->id_fecha_jurado_alumn }}"/>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <h4>¿ Seguro que quiere autorizar, para que el estudiante agregue su jurado de titulación? </h4>
    </div>
</div>