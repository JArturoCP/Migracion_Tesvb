
@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <script>
        $(document).ready(function()
        {
            Highcharts.chart('ver_grafica', {
                chart: {
                    type: 'column',
                    width: 1000,
                    x:1000,
                },
                title: {
                    text: 'Resultado Grafico:'
                },

                xAxis: {
                    type: 'category',
                    title: {
                        text: 'Aspectos evaluados'
                    }
                },
                yAxis: {
                    title: {
                        text: 'Porcentaje'
                    }
                },
                legend: {
                    enabled: false
                },
                plotOptions: {
                    series: {
                        borderWidth: 0,
                        dataLabels: {
                            enabled: true,
                            format: '{point.y:.2f}%'
                        }
                    }
                },

                tooltip: {
                    headerFormat: '<span style="font-size:3px">{series.name}</span><br>',
                    pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b><br/>'
                },

                series: [{
                    name: 'CRITERIO',
                    colorByPoint: true,
                    data:
                        [
                                @foreach ($datos as $dato)
                            {
                                name: 'A',
                                y: {{$dato->gestion }},
                            },
                                @endforeach
                                @foreach ($datos as $dato)
                            {
                                name: 'B',
                                y: {{$dato->actitud }},
                            },
                                @endforeach
                                @foreach ($datos as $dato)
                            {
                                name: 'C',
                                y: {{$dato->disponibilidad_confianza}},
                            },
                                @endforeach
                                @foreach ($datos as $dato)
                            {
                                name: 'D',
                                y: {{$dato->servicios_del_programa_de_tutoria}},
                            },
                                @endforeach
                                @foreach ($datos as $dato)
                            {
                                name: 'E',
                                y: {{$dato->tus_logros_y_avances}},
                            },
                            @endforeach
                        ]
                }]

            });
            $('#exportar').click(function()
            {


                var chart=$('#ver_grafica').highcharts();
                console.log(chart.getSVG());


                var direccion="192.168.43.226:8004";
                //var direccionimg="hola";
                var obj = {},
                    exportUrl = 'http://'+direccion;
                obj.type = 'image/png';
                obj.async = true;
                obj.svg=chart.getSVG();

                $.ajax
                ({
                    type: 'post',
                    url: exportUrl,
                    data: obj,
                    success: function (data)
                    {
                        console.log(exportUrl+data);
                        // TNotify.alert(direccionimg);
                        //var imgContainer = $("#formgeneral");
                        //$('<img>').attr('src', exportUrl + data).attr('width', '250px').appendTo(imgContainer);
                        // $('<a>or Download Here</a>').attr('href', exportUrl + data).appendTo(imgContainer);
                        // $('<input type="text" class="form-control"  placeholder="" id="dir_imagen" name="dir_imagen" value="exportUrl+data">').appendTo(imgContainer);

                        var direccionimg=exportUrl+data;


                        $("#dir_imagen").val(direccionimg);
                        $("#formgeneral").submit();

                    }
                });
            });
        });
    </script>


    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:bg-sky-100 tw:dark:bg-sky-500/15 tw:text-white tw:text-center">
                <h4 >Carrera: {{ $datos[0]->carrera }}</h4>
                <h4 >Tutor: {{ $datos[0]->nombre_tutor }}</h4>
                <h4 >Semestre: {{ $datos[0]->grupo }}</h4>
            </div>

        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <p></p>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-2/12 tw:ml-[75%] tw:px-2">
            <a id="exportar" class="crear tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" target="_blank"><span class="fa fa-print"  aria-hidden="true"></span> Imprimir</a>

        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <p></p>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:md:w-full tw:px-2">
            <div id="ver_grafica">

            </div>
        </div>
    </div>

    <div>
        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Aspectos Evaluados</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <th>A</th>
                <td>Percepción respecto a tu tutor(a) en la Gestión</td>
            </tr>
            <tr>
                <td>B</td>
                <td>Percepción respecto a tu tutor(a) en la Actitud</td>
            </tr>
            <tr>
                <th>C</th>
                <td>Percepción respecto a tu tutor(a) en la disponibilidad y confianza</td>
            </tr>
            <tr>
                <td>D</td>
                <td>Percepción respecto a los servicios del programa de Tutoría</td>
            </tr>
            <tr>
                <th>E</th>
                <td>Percepción respecto a tus logros y avances</td>
            </tr>
            </tbody>
        </table>
</div>
    </div>

    <div style="display: none">
        <form class="" roles="form" action="/tutorias/evaluacion_tutor/imprime_grafica" method="post" id="formgeneral" >
            {{ csrf_field() }}
            <div class="tw:mb-4">
                <input type="text" id="id_asigna_tutor" name="id_asigna_tutor" value="{{$datos[0]->id_asigna_tutor}}" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                <input type="text" id="dir_imagen" name="dir_imagen" value="" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
            </div>
        </form>
    </div>
</div>
@endsection
