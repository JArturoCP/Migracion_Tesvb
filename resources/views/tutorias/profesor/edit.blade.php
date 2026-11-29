@extends('layouts.panel')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <form action="{{route('canalizados.update',$plan->id_canalizacion)}}" method="post">
        @csrf
        @method('PUT')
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
                                            <td scope="col" >FECHA CITA ANTERIOR: <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_canalizacion_anterior" name="fecha_canalizacion_anterior" value="{{$plan->fecha_canalizacion_anterior}}"></td>
                                        </tr>
                                        <tr>
                                            <td scope="row" colspan="3">NOMBRE DEL ESTUDIANTE:
                                                @foreach ($alumno as $al)
                                                    {{$al->nombre}} {{$al->apaterno}} {{$al->amaterno}}
                                            @endforeach
                                            </td>
                                            <td>GRUPO:
                                                @foreach ($grupo as $dato)
                                                    {{$dato->grupo}}
                                                @endforeach
                                            </td>
                                            <td scope="col" >FECHA CITA: <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_canalizacion" name="fecha_canalizacion" value="{{$plan->fecha_canalizacion}}"></td>
                                        </tr>
                                        <tr>
                                            <td scope="row" colspan="3">NOMBRE DEL TUTOR:
                                                @foreach ($prof as $dato)
                                                    {{$dato->nombre}}
                                                @endforeach
                                            </td>
                                            <td>HORA: <input type="time" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="hora" name="hora" value="{{$plan->hora}}"></td>
                                            </td>
                                            <td scope="col" >FECHA DE SIGUIENTE CITA: <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_canalizacion_siguiente" name="fecha_canalizacion_siguiente" value="{{$plan->fecha_canalizacion_siguiente}}"></td>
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
                                            <th scope="row" colspan="6" rowspan="9" ><textarea type="text" id="observaciones" name="observaciones" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500">{{$plan->observaciones}}</textarea></th>
                                        </tr>
                                        <tr>
                                            <td>Indisciplina:</td>
                                            @if($plan->aspectos_sociologicos1 !=null)
                                                <td> <input type="checkbox" class="" id="aspectos_sociologicos1" name="aspectos_sociologicos1" value="1" checked></td>
                                            @else
                                                <td> <input type="checkbox" class="" id="aspectos_sociologicos1" name="aspectos_sociologicos1" value="1"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Problemas de integración:</td>
                                            @if($plan->aspectos_sociologicos1=null)
                                                <td> <input type="checkbox" class="" id="aspectos_sociologicos2" name="aspectos_sociologicos2" value="1" checked></td>
                                            @else
                                                <td> <input type="checkbox" class="" id="aspectos_sociologicos2" name="aspectos_sociologicos2" value="1"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Problemas familiares:</td>
                                            @if($plan->aspectos_sociologicos3 !=null)
                                                <td> <input type="checkbox" class="" id="aspectos_sociologicos3" name="aspectos_sociologicos3" value="1" checked></td>
                                            @else
                                                <td> <input type="checkbox" class="" id="aspectos_sociologicos3" name="aspectos_sociologicos3" value="1"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <th scope="row" colspan="3" >Aspectos académicos</th>
                                        </tr>
                                        <tr>
                                            <td>Dificultades de concentración:</td>
                                            @if($plan->aspectos_academicos1 !=null)
                                                <td> <input type="checkbox" class="" id="aspectos_academicos1" name="aspectos_academicos1" value="1" checked></td>
                                            @else
                                                <td> <input type="checkbox" class="" id="aspectos_academicos1" name="aspectos_academicos1" value="1"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Falta de motivación académica:</td>
                                            @if($plan->aspectos_academicos2 !=null)
                                                <td> <input type="checkbox" class="" id="aspectos_academicos2" name="aspectos_academicos2" value="1" checked></td>
                                            @else
                                                <td> <input type="checkbox" class="" id="aspectos_academicos2" name="aspectos_academicos2" value="1"></td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Bajo rendimiento académico:</td>
                                            @if($plan->aspectos_academicos3 !=null)
                                                <td> <input type="checkbox" class="" id="aspectos_academicos3" name="aspectos_academicos3" value="1" checked></td>
                                            @else
                                                <td> <input type="checkbox" class="" id="aspectos_academicos3" name="aspectos_academicos3" value="1"></td>
                                            @endif
                                        </tr>

                                        <tr>
                                            <th scope="row" colspan="3">OTROS (especifique):<br><textarea type="text" id="otros" name="otros" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500">{{$plan->otros}}</textarea></th>
                                        </tr>
                                        </tbody>
                                    </table>
</div>

                                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                        <thead>
                                        <tr>
                                            <th scope="col" colspan="2">¿EL TUTOR REQUIERE NOTIFICACIÓN PERIÓDICA DE LOS AVANCES DEL CASO?</th>
                                            <th scope="col" >STATUS DE LA CANALIZACIÓN</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                                <select name="notificacion" id="notificacion" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                                                    @if($plan->notificacion !=null)
                                                        @if($plan->notificacion ==1)
                                                            <option value="">Elija Opcion</option>
                                                            <option value="1" selected>Si</option>
                                                            <option value="0">No</option>
                                                        @else
                                                            <option value="">Elija Opcion</option>
                                                            <option value="1">Si</option>
                                                            <option value="0" selected>No</option>
                                                        @endif
                                                    @else
                                                        <option value="" selected>Elija Opcion</option>
                                                        <option value="1">Si</option>
                                                        <option value="0">No</option>
                                                    @endif
                                                </select>
                                            </td>
                                            <td rowspan="">CORREO: <br>@foreach ($prof as $dato)
                                                    {{$dato->correo}}
                                                @endforeach
                                            </td>
                                            <td>
                                                @if($plan->status ==0)
                                                    <div class="tw:flex tw:items-center tw:gap-2">
                                                        <input type="radio" class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" id="status" name="status" value="0" checked>
                                                        <label class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300" for="materialGroupExample2">En Proceso</label>
                                                    </div>
                                                    <div class="tw:flex tw:items-center tw:gap-2">
                                                        <input type="radio" class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" id="status" name="status" value="1">
                                                        <label class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300" for="materialGroupExample3">Terminado</label>
                                                    </div>
                                                @else
                                                    @if($plan->status ==1)
                                                        <div class="tw:flex tw:items-center tw:gap-2">
                                                            <input type="radio" class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" id="status" name="status" value="0">
                                                            <label class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300" for="materialGroupExample2">En Proceso</label>
                                                        </div>

                                                        <div class="tw:flex tw:items-center tw:gap-2">
                                                            <input type="radio" class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" id="status" name="status" value="1" checked>
                                                            <label class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300" for="materialGroupExample3">Terminado</label>
                                                        </div>
                                                    @else
                                                        <div class="tw:flex tw:items-center tw:gap-2">
                                                            <input type="radio" class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" id="status" name="status" value="0">
                                                            <label class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300" for="materialGroupExample2">En Proceso</label>
                                                        </div>

                                                        <div class="tw:flex tw:items-center tw:gap-2">
                                                            <input type="radio" class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" id="status" name="status" value="1">
                                                            <label class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300" for="materialGroupExample3">Terminado</label>
                                                        </div>
                                                    @endif
                                                @endif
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
                                                        @if($plan->id_area ==$dato->id_area)
                                                            <option value="{{$dato->id_area}}" selected>{{$dato->descripcion_area}}</option>
                                                        @else
                                                            <option value="{{$dato->id_area}}">{{$dato->descripcion_area}}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
</div>
                                    <div style="display: none">
                                        @foreach ($alumno as $al)
                                            <input type="number" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  id="id_alumno" name="id_alumno" value="{{$al->id_alumno}}">
                                        @endforeach
                                        @foreach ($prof as $dato)
                                            <input type="number" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  id="id_personal" name="id_personal" value="{{$dato->id_personal}}">
                                        @endforeach
                                    </div>
                                    <div align="center">
                                        <input type="submit" value="Editar">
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
