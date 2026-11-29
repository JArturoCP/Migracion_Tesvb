
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <p class="tw:text-center"><b>PROFESOR: {{ $profesor->nombre }}</b></p>

    </div>
</div>

<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <input type="hidden" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_abreviacion_prof"  name="id_abreviacion_prof" value="{{ $profesor->id_abreviacion_prof }}" required>

            <div class="dropdown">
                <label for="selectLugar_s">Selecciona Titulo</label>
                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_abreviacion" name="id_abreviacion"  required >
                    <option disabled selected hidden>Selecciona una opción</option>
                    @foreach($abreviaciones as $abreviacion)
                        @if($profesor->id_abreviacion == $abreviacion->id_abreviacion)
                            <option value="{{$abreviacion->id_abreviacion}}" selected="selected" >{{$abreviacion->titulo}}</option>
                        @else
                            <option value="{{$abreviacion->id_abreviacion}}"> {{$abreviacion->titulo}}</option>
                        @endif
                    @endforeach
                </select>
            </div>

        <br>
    </div>

</div>