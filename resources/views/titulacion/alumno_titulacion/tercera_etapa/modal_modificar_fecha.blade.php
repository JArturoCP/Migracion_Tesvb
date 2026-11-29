

<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="id_fecha_jurado_alumn" name="id_fecha_jurado_alumn"  value="{{ $registro_fecha->id_fecha_jurado_alumn }}" />

    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <h2 for="deparamento">Selecciona fecha Titulación</h2>
            <div class='date tw:flex tw:w-full tw:items-stretch' data-date-format="dd-mm-yyyy" id='datetimepicker11'  style="font-size: 25px; size: 25px">
                <input type='text' id="fecha_titulacion" name="fecha_titulacion" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  value="{{ $registro_fecha->fecha_titulacion }}" required />
                <span class="tw:inline-flex tw:items-center tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-3 tw:text-sm tw:text-gray-600 tw:dark:text-gray-400" >
                                        <span class="fa fa-calendar">
                                     </span>
                                    </span>
            </div>

        </div>
    </div>
</div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">

        <div class="tw:mb-4">
            <div class="dropdown">
                <h2 for="hora">Selecciona horario de titulación</h2>
                <select name="horario" id="horario" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" >
                    <option  disabled selected hidden>Selecciona hora de titulación</option>
                    @foreach($horarios as $horario)
                        @if($horario->id_horarios_dias == $registro_fecha->id_horarios_dias)
                            <option value="{{$horario->id_horarios_dias}}" selected="selected" >{{$horario->horario_dia}}</option>
                        @else
                        <option value="{{$horario->id_horarios_dias}}" >{{$horario->horario_dia}}</option>
                        @endif
                    @endforeach
                </select>
                <br>
            </div>
        </div>
    </div>
    </div>



<script>

    $(document).ready(function() {

        $('#datetimepicker11').datepicker({
            daysOfWeekDisabled: [0,6],
            autoclose: true,
            language: 'es',
            startDate: '+0d',
        });
    });

</script>