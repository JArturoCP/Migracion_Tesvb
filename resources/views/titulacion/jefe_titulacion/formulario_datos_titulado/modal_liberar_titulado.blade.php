<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <h4>No. cuenta: {{ $datos_alumno->no_cuenta }}</h4>
        <h4>Estudiante: {{ $datos_alumno->nombre_al }} {{ $datos_alumno->apaterno }} {{ $datos_alumno->amaterno }} </h4>
    </div>

</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <h3>Liberar titulado</h3>
        <div class="tw:mb-4">
            <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_alumno" name="id_alumno" type="hidden" value="{{ $datos_alumno->id_alumno }}"/>
        </div>
    </div>
</div>