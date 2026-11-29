<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="id_jurado_alumno" name="id_jurado_alumno"  value="{{ $registro_jurado->id_jurado_alumno }}" />

    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">

    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">

        <div class="tw:mb-4">
            <div class="dropdown">
                <h2 for="hora">Selecciona secrertario de tu jurado</h2>
                <select name="secretario" id="secretario" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" >
                    <option  disabled selected hidden>Selecciona secretario</option>
                    @foreach($personales as $personal)

                        @if($registro_jurado->id_personal == $personal->id_personal)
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
</div>
