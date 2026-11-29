<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:md:w-10/12 tw:md:ml-[8.3333%] tw:px-2">

        <p class="tw:text-center">Nombre del tutor: {{ $datos_grupo->nombre }}</p>
        <p class="tw:text-center">Generación: {{ $datos_grupo->generacion }}</p>
        <p class="tw:text-center">Grupo: {{ $datos_grupo->grupo }}</p>
        <input type="hidden" id="id_grupo_semestre" name="id_grupo_semestre" value="{{ $datos_grupo->id_grupo_semestre }}">
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:md:w-10/12 tw:ml-[8.3333%] tw:px-2">
        <label for="exampleInputEmail1">Elige el semestre </label>
        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_grupo_tutorias" name="id_grupo_tutorias" >
            <option  disabled selected hidden>Selecciona semestre</option>
            @foreach($semestres as $semestre)
                @if($datos_grupo->id_grupo_tutorias == $semestre->id_grupo_tutorias)
                    <option value="{{$semestre->id_grupo_tutorias}}" selected="selected">{{$semestre->descripcion}}</option>
                @else
                    <option value="{{$semestre->id_grupo_tutorias}}" data-esta="{{$semestre->descripcion}}">{{$semestre->descripcion}}</option>
                @endif
            @endforeach

        </select>
        <p><br></p>
    </div>
</div>