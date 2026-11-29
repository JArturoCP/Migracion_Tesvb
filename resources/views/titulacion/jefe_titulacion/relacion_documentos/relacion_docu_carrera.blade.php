@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app', ['datepicker' => true])
@section('content')
<div class="tw-pantalla">
    <main>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                        <h3 class="tw:text-center">RELACIÓN DE DOCUMENTOS <br>
                            @if($estado_consulta_dia > 0)
                            Fecha consultada: {{ $fecha }}</h3>
                            @endif
                    </div>
                </div>
            </div>
        </div>
        @if($estado_consulta_dia == 0)
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[33.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4 tw:text-center">
                            <div class="tw:mb-4">
                                <label for="deparamento">Selecciona la fecha del dia a consultar</label>
                                <div class='date tw:flex tw:w-full tw:items-stretch' data-date-format="dd/mm/yyyy" id='fecha_dia' >
                                    <input type='text' id="fecha_dia1" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required />
                                    <span class="tw:inline-flex tw:items-center tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-3 tw:text-sm tw:text-gray-600 tw:dark:text-gray-400">
                                        <span class="fa fa-calendar">
                                     </span>
                                    </span>
                                </div>

                            </div>
                            <button  id="ver_consulta_fecha" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Consutar</button>

                        </div>
                    </div>
                </div>
            </div>
            @elseif($estado_consulta_dia == 1)
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[33.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4 tw:text-center">
                            <div class="tw:mb-4">
                                <label for="deparamento">Selecciona la fecha del dia a consultar</label>
                                <div class='date tw:flex tw:w-full tw:items-stretch' data-date-format="dd/mm/yyyy" id='fecha_dia' >
                                    <input type='text' id="fecha_dia2" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  value="{{$fecha_dia}}" required />
                                    <span class="tw:inline-flex tw:items-center tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-3 tw:text-sm tw:text-gray-600 tw:dark:text-gray-400">
                                        <span class="fa fa-calendar">
                                     </span>
                                    </span>
                                </div>

                            </div>
                            <button  id="ver_consulta_fecha2" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Consutar</button>

                        </div>
                    </div>
                </div>
            </div>
            @if($contar_relacion_actas_ti == 0)
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                <h3 class="tw:text-center">No hay titulaciones en este día </h3>

                            </div>
                        </div>
                    </div>
                </div>
            @else
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[33.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4 tw:text-center">
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                <thead>
                                <tr>
                                    <th>Relación de documentos</th>
                                    <th>Ver documento</th>
                                    <th>No. de estudiante titulado</th>

                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>Relación de títulos</td>
                                    <td><button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:text-center tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.location='{{url('/titulacion/relacion_titulos/'.$fecha)}}'">Ver Documento </button></td>
                                    <td>{{ $contar_relacion_actas_ti}}</td>
                                </tr>
                                <tr>
                                    <td>Relación de actas de titulación</td>
                                    <td><button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:text-center tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.location='{{url('/titulacion/relacion_actas_titulos/'.$fecha)}}'">Ver Documento </button></td>
                                    <td>{{ $contar_relacion_actas_ti}}</td>

                                </tr>
                                <tr>
                                    <td>Relación de mención honorifica</td>
                                    <td><button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:text-center tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.location='{{url('/titulacion/relacion_mencion_honorifica/'.$fecha)}}'">Ver Documento </button></td>
                                    <td>{{ $contar_relacion_mencion}}</td>

                                </tr>
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>
            </div>
            </div>
            @endif

        @endif

        <script type="text/javascript">
            $(document).ready( function() {
                $('#fecha_dia').datepicker({
                    daysOfWeekDisabled: [0,6],
                    autoclose: true,
                    language: 'es',

                });

                $("#ver_consulta_fecha").click(function (){

                    var fecha_dia=$("#fecha_dia1").val();
                    var fecha_dia = fecha_dia.split("/").reverse().join("-");
                    var fecha_dia = fecha_dia.split("-").reverse().join("-");

                    window.location.href='/titulacion/consultar_fecha_dia_relacion_doc/'+fecha_dia ;

                });
                $("#ver_consulta_fecha2").click(function (){

                    var fecha_dia=$("#fecha_dia2").val();
                    var fecha_dia = fecha_dia.split("/").reverse().join("-");
                    var fecha_dia = fecha_dia.split("-").reverse().join("-");

                    window.location.href='/titulacion/consultar_fecha_dia_relacion_doc/'+fecha_dia ;

                });
            });


        </script>



</div>
@endsection