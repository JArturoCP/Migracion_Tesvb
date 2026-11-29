<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <h3> No. Cuenta: {{ $reg->no_cuenta }}</h3>
        <h3> Nombre del estudiante: {{ $reg->nombre_al  }} {{ $reg->apaterno  }} {{ $reg->amaterno  }}</h3>
    </div>
</div>

<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="dropdown">
            <label for="exampleInputEmail1">Selecciona  el estado del folio del titulo <b class="tw:text-red-600 tw:dark:text-red-400" style="font-size: 23px">*</b></label>
            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"placeholder="selecciona una Opcion" id="estados" name="estados" >
                <option disabled selected hidden>Selecciona una opción</option>
                @foreach($estados_folio_titulo as $estado)
                    @if($datos_numero_titulos->id_estado_numero_titulo ==$estado->id_estado_numero_titulo)
                        <option value="{{$estado->id_estado_numero_titulo}}" selected="selected">{{$estado->estado_numero_titulo}}</option>
                    @else
                        <option value="{{$estado->id_estado_numero_titulo}}">{{$estado->estado_numero_titulo}}</option>
                    @endif

                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <label for="descripcion_oficio">Comentario modificación</label>
            <input type="hidden" id="id_numero_titulo" name="id_numero_titulo" value="{{ $datos_numero_titulos->id_numero_titulo }}">
            <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" id="comentario_modificacion"  name="comentario_modificacion" rows="2"  onkeyup="javascript:this.value=this.value.toUpperCase();" type="text" value=""  required></textarea>

        </div>
    </div>
</div>