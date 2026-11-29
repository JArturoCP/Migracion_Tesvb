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
                                y: {{$dato->satisfacion }},
                            },
                                @endforeach
                                @foreach ($datos as $dato)
                            {
                                name: 'B',
                                y: {{$dato->necesidades }},
                            },
                                @endforeach
                                @foreach ($datos as $dato)
                            {
                                name: 'C',
                                y: {{$dato->factores}},
                            },
                            @endforeach
                        ]
                }]

            });
            $('#exportar').click(function()
            {


                var chart=$('#ver_grafica').highcharts();
                console.log(chart.getSVG());


                var direccion="177.244.44.90:8006/";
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
                <h4><strong>Autoevaluación</strong></h4>
            </div>

        </div>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <p></p>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-2/12 tw:ml-[75%] tw:px-2">
            <a id="exportar" class="crear tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" target="_blank" style="color: whitesmoke"><span class="fa fa-print"  aria-hidden="true"></span> Imprimir</a>
        </div>
    </div>



    <div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <p><center><strong>Cuestionario al tutor</strong></center></p>
        </div>
        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="paginar_cuest" class="tw-tabla">
            <thead>
            <tr>
                <th class="tw:text-center">No</th>
                <th class="tw:text-center">Pregunta</th>
                <th></th>
                <th class="tw:text-center"><label align="right" class="tw:text-right">Resultado</label></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($preguntas as $pregunta)
                <tr>
                    <th scope="row"><label><strong>{{$pregunta->id_eva_cuestionario}}</strong></label></th>
                    <td colspan="2"><label>{{$pregunta->descripcion}}</label></td>
                    <td><label>{{$pregunta->cal}}</label></td>
                </tr>
            @endforeach
            @foreach ($datos as $dato)
                <tr>
                    <td>Comentario: </td>
                    <td>{{$dato->comentario}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
</div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <p></p>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:md:w-full tw:px-2">
            <div id="ver_grafica">
|
            </div>
        </div>
    </div>

    <div>
        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
            <thead>
            <tr>
                <th scope="col" class="tw:text-center">#</th>
                <th scope="col" class="tw:text-center">Aspectos Evaluados</th>
            </tr>
            </thead>
            <tbody>
            <tr class="tw:text-center">
                <th>A</th>
                <td>Satisfacción de su desempeño como tutor</td>
            </tr>
            <tr class="tw:text-center">
                <th>B</th>
                <td>Necesidades de formación</td>
            </tr>
            <tr class="tw:text-center">
                <th>C</th>
                <td>Factores que afectan mi desempeño como tutor</td>
            </tr>
            </tbody>
        </table>
</div>
    </div>


</div>
@endsection