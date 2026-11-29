@extends('layouts.panel')
@section('title', 'Titulacion')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                    <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Ver titulados liberados <br>(PROGRAMAS DE ESTUDIO) </h3>
                </div>
                <div class="tw:p-5 tw:sm:p-6" >
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[66.6667%] tw:px-2">
                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="exportar_est">Exportar titulados por año</button>
                        </div>
                        <div class="tw:w-full tw:lg:w-2/12 tw:px-2">

                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.location='{{ url('/titulacion/exportar_alumnos_liberados/' ) }}'">Exportar titulados</button>
                            <p><br><br></p>
                        </div>
                    </div>

                    <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                        <ul class="nav-stacked tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" style="border: 2px solid black; border-radius: 7px">
                            @foreach($carreras as $carrera)
                                <li><a data-toggle="pill" href="#" onclick="window.location='{{ url('/titulacion/registro_titulados_carrera/'.$carrera->id_carrera ) }}'"  style="border-bottom: 2px solid black">   {{$carrera->nombre}}</a></li>

                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <x-panel.modal id="modal_sel_year" tamano="lg" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Busqueda de titulados por años</h4>
                    </div>
                    <div class="tw-modal-cuerpo">
                        <div id="contenedor_sel_year">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <button  type="button" style="" id="buscar" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Buscar</button>
                    </div>

            
        
    </x-panel.modal>

    <script>

        $(document).ready(function() {
           $("#exportar_est").click(function (){
               $.get("/titulacion/seleccionar_year/",function(request){
                   $("#contenedor_sel_year").html(request);
                   $("#modal_sel_year").modal('show');

               });
           });
           $("#buscar").click(function (){
               var id_year=$("#id_year").val();

               if(id_year == null){
                   swal({
                       position: "top",
                       type: "warning",
                       title: "Selecciona año",
                       showConfirmButton: false,
                       timer: 3500
                   });
               }else{
                   window.location.href='/titulacion/exportar_excel_yeartitulados/'+id_year ;

               }
           })


        });
    </script>


</div>
@endsection