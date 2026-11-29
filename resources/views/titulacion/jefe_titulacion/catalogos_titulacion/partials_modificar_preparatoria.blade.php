<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <label for="descripcion_oficio">Nombre del comisionado</label>
            <input type="hidden" id="id_preparatoria" name="id_preparatoria" value="{{ $preparatoria->id_preparatoria }}">
            <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" id="nombre_preparatoria"  name="nombre_preparatoria" rows="2"  onkeyup="javascript:this.value=this.value.toUpperCase();" type="text" value=""  required>{{ $preparatoria->preparatoria }}</textarea>

        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="dropdown">
            <label for="exampleInputEmail1">Estado de la  dependencia de la comisión<b class="tw:text-red-600 tw:dark:text-red-400" style="font-size: 23px">*</b></label>
            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"placeholder="selecciona una Opcion" id="estados" name="estados" >
                <option disabled selected hidden>Selecciona una opción</option>
                @foreach($estados as $estados)
                    @if($preparatoria->id_entidad_federativa ==$estados->id_entidad_federativa)
                        <option value="{{$estados->id_entidad_federativa}}" selected="selected">{{$estados->nom_entidad}}</option>
                    @else
                        <option value="{{$estados->id_entidad_federativa}}">{{$estados->nom_entidad}}</option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="dropdown">
            <label for="exampleInputEmail1">Selecciona tipo de estudio de antecedente<b class="tw:text-red-600 tw:dark:text-red-400" style="font-size: 23px">*</b></label>
            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"placeholder="selecciona una Opcion" id="id_tipo_estudio_antecedente" name="id_tipo_estudio_antecedente" >
                <option disabled selected hidden>Selecciona una opción</option>
                @foreach($tipo_estudio_antecedente as $tipo)
                    @if($tipo->id_tipo_estudio_antecedente ==$preparatoria->id_tipo_estudio_antecedente)
                        <option value="{{$tipo->id_tipo_estudio_antecedente}}" selected="selected">{{$tipo->tipo_estudio_antecedente }} (tipo educativo: {{$tipo->tipo_educativo_atecedente }})</option>
                    @else
                        <option value="{{$tipo->id_tipo_estudio_antecedente}}">{{$tipo->tipo_estudio_antecedente }} (tipo educativo: {{$tipo->tipo_educativo_atecedente }})</option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>
</div>