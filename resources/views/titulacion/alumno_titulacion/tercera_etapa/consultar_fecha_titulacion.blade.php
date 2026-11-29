@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app', ['datepicker' => true])
@section('content')
<div class="tw-pantalla">

    <main class="tw:w-full tw:lg:w-full tw:px-2">


        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <x-panel.encabezado titulo="Enviar registro de jurado y fecha de titulación" :migas="['Titulación' => null]" />
            </div>
        </div>

        @if($estado == 0)
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <h3 class="tw:text-center">Consultar semana para titularme</h3>
                            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4">
                        <label for="deparamento">Selecciona fecha inicial</label>
                        <div class='date tw:flex tw:w-full tw:items-stretch' data-date-format="dd/mm/yyyy" id='fecha_inicial' >
                            <input type='text' id="fecha_inicial1" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required />
                            <span class="tw:inline-flex tw:items-center tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-3 tw:text-sm tw:text-gray-600 tw:dark:text-gray-400">
                                        <span class="fa fa-calendar">
                                     </span>
                                    </span>
                        </div>

                    </div>

                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">

                    <div id="siguiente" class="tw:mb-4"></div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">

                    <div id="boton" ></div>
                </div>
            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if($estado == 1)


        @endif



    </main>

    <script type="text/javascript">
        $(document).ready( function() {
            $('#fecha_inicial').datepicker({
                daysOfWeekDisabled: [0,2,3,4,5,6],
                autoclose: true,
                language: 'es',
                startDate: '-8d',
            });
            $("#fecha_inicial").change(function(e){

                var fecha_inicial= e.target.value;
                var dias = 4;
                var dia=fecha_inicial.substring(0,2);
                var mes=fecha_inicial.substring(3,5);
                var year=fecha_inicial.substring(6,10);

                var nueva_fecha=year+'/'+mes+'/'+dia;
                var TuFecha = new Date(nueva_fecha);

                TuFecha.setDate(TuFecha.getDate() + dias);
                //formato de salida para la fecha
                var  resultado = TuFecha.getFullYear() + '/' +
                    (TuFecha.getMonth() + 1) + '/' + TuFecha.getDate();
                var dia1=resultado.substring(8,10);
                var mes2=resultado.substring(5,7);
                var year2=resultado.substring(0,4);

                var nueva_fecha_final =dia1+'/'+mes2+'/'+year2;


                $('#siguiente').empty();
                $('#siguiente').append('<label for="fecha final">Fecha final</label>' +
                    '<input class="form-control" id="fecha_final" value="'+nueva_fecha_final+'" readonly/>' );
                $('#boton').empty();
                $('#boton').append('<label for="fecha final"><br></label><br>' +
                    ' <button  id="ver_consulta_fecha" class="btn btn-info">Consutar</button>');

            });
            $("#boton").on('click','#ver_consulta_fecha',function(event) {
                var fecha_i=$("#fecha_inicial1").val();
                var fecha_f=$("#fecha_final").val();
                var fecha_inicial = fecha_i.split("/").reverse().join("-");
                var fecha_final = fecha_f.split("/").reverse().join("-");

                window.location.href='/titulacion/consultar_fechas_titulacion/'+fecha_inicial+'/'+fecha_final ;

            });
        });


    </script>

    <style>
        .mostrar{
            display: list-item;
            opacity: 1;
            background: rgba(44,38,75,0.849);
        }
    </style>

</div>
@endsection