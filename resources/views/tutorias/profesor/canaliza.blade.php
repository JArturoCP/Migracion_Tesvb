@extends('layouts.panel')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <form action="{{url('canalizacion')}}" method="post">
        {{ csrf_field() }}
        <div class="tw:w-full">
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:justify-center">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4"></div>
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:lg:w-full tw:px-2">
                                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                        <thead>
                                        <tr>
                                            <th scope="col" colspan="4" class="tw:text-center">DATOS DEL ESTUDIANTE</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td scope="col" colspan="3">CARRERA:
                                                @foreach ($carreras as $dato)
                                                    {{$dato->nombre}}
                                                @endforeach
                                            </td>
                                            <td scope="col">SEMESTRE:
                                                @foreach ($semestre as $dato)
                                                    {{$dato->descripcion}}
                                                @endforeach
                                            </td>
                                            <td scope="col" >FECHA CITA ANTERIOR: <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_canalizacion_anterior" name="fecha_canalizacion_anterior"></td>
                                        </tr>
                                        <tr>
                                            <td scope="row" colspan="3">NOMBRE DEL ESTUDIANTE: {{$alumno->nombre}} {{$alumno->apaterno}} {{$alumno->amaterno}}</td>
                                            <td>GRUPO:
                                                @foreach ($grupo as $dato)
                                                    {{$dato->grupo}}
                                                @endforeach
                                            </td>
                                            <td scope="col" >FECHA CITA: <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_canalizacion" name="fecha_canalizacion"></td>
                                        </tr>
                                        <tr>
                                            <td scope="row" colspan="3">NOMBRE DEL TUTOR:
                                                @foreach ($prof as $dato)
                                                    {{$dato->nombre}}
                                                @endforeach
                                            </td>
                                            <td>HORA: <input type="time" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="hora" name="hora" ></td>
                                            </td>
                                            <td scope="col" >FECHA DE SIGUIENTE CITA: <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_canalizacion_siguiente" name="fecha_canalizacion"></td>
                                        </tr>
                                        </tbody>
                                    </table>
</div>

                                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                        <thead>
                                        <tr>
                                            <th scope="col" colspan="4" class="tw:text-center">OBSERVACIONES</th>
                                            <th scope="col" class="tw:text-center">OBSERVACIONES GENERALES</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <th scope="row" colspan="3" >Aspectos sociológicos</th>
                                            <th scope="row" colspan="6" rowspan="9" ><textarea type="text" id="observaciones" name="observaciones" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500"></textarea></th>
                                        </tr>
                                        <tr>
                                            <td>Indisciplina:</td>
                                            <td> <input type="checkbox" class="" id="aspectos_sociologicos1" name="aspectos_sociologicos1" value="1"></td>
                                        </tr>
                                        <tr>
                                            <td>Problemas de integración:</td>
                                            <td> <input type="checkbox" class="" id="aspectos_sociologicos2" name="aspectos_sociologicos2" value="1"></td>
                                        </tr>
                                        <tr>
                                            <td>Problemas familiares:</td>
                                            <td> <input type="checkbox" class="" id="aspectos_sociologicos3" name="aspectos_sociologicos3" value="1"></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" colspan="3" >Aspectos académicos</th>
                                        </tr>
                                        <tr>
                                            <td>Dificultades de concentración:</td>
                                            <td> <input type="checkbox" class="" id="aspectos_academicos1" name="aspectos_academicos1" value="1"></td>
                                        </tr>
                                        <tr>
                                            <td>Falta de motivación académica:</td>
                                            <td> <input type="checkbox" class="" id="aspectos_academicos2" name="aspectos_academicos2" value="1"></td>
                                        </tr>
                                        <tr>
                                            <td>Bajo rendimiento académico:</td>
                                            <td> <input type="checkbox" class="" id="aspectos_academicos3" name="aspectos_academicos3" value="1"></td>
                                        </tr>

                                        <tr>
                                            <th scope="row" colspan="3">OTROS (especifique):<br><textarea type="text" id="otros" name="otros" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500"></textarea></th>
                                        </tr>
                                        </tbody>
                                    </table>
</div>

                                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                        <tbody>
                                        <tr>
                                            <td rowspan="">CORREO: <br>@foreach ($prof as $dato)
                                                    {{$dato->correo}}
                                                @endforeach
                                            </td>
                                            <td>
                                                <div class="tw:flex tw:items-center tw:gap-2">
                                                    <input type="radio" class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" id="status" name="status" value="0">
                                                    <label class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300" for="materialGroupExample2">En Proceso</label>
                                                </div>

                                                <div class="tw:flex tw:items-center tw:gap-2">
                                                    <input type="radio" class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" id="status" name="status" value="1">
                                                    <label class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300" for="materialGroupExample3">Terminado</label>
                                                </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
</div>

                                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                        <thead>
                                        <tr>
                                            <th scope="col" colspan="3">Área a canalizar tutorado</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                                <select name="id_area" id="id_area" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                                                    <option value="" selected>Elija área a canalizar</option>
                                                    @foreach ($areas as $dato)
                                                        <option value="{{$dato->id_area}}" >{{$dato->descripcion_area}}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
</div>
                                    <div style="display: none">
                                        <input type="number" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  id="id_alumno" name="id_alumno" value="{{$alumno->id_alumno}}">
                                        @foreach ($prof as $dato)
                                            <input type="number" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  id="id_personal" name="id_personal" value="{{$dato->id_personal}}">
                                        @endforeach

                                    </div>
                                    <div align="center">
                                        <input type="submit" value="Agregar">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>
@endsection

<script src="{{asset('js/jquery.js')}}"></script>
<script>
    $(document).ready(function () {
        $('#final').click(function(){
            var con= true;
            var datos = $('#form-cana').serialize();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "profesor",
                method: "POST",
                dataType: "json",
                data:datos,
                //window:location = "profesor.canalizacion"
            });
        });
    });
</script>