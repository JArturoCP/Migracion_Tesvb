@extends('layouts.panel')
@section('title', 'Titulacion')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <x-panel.encabezado titulo="EDITAR CEDULA Y TITULO DEL JURADO" :migas="['Titulación' => null]" />
        </div>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[8.3333%] tw:px-2">
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <x-panel.encabezado titulo="PROFESORES" :migas="['Titulación' => null]" />
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="tabla_profesores" class="tw-tabla tw-tabla-bordes" Style="background: white;" >
                        <thead>
                        <tr>
                            <th>TITULO</th>
                            <th>NOMBRE DEL PROFESOR</th>
                            <th>CEDULA</th>

                        </tr>
                        </thead>
                        <tbody>

                        @foreach($profesores as $profesor)
                            <tr>
                                <td class="tw:text-center">{{$profesor->titulo }}<a  class="btn_edit_titulo tw:float-left" data-id_abreviacion_prof="{{$profesor->id_abreviacion_prof}}" data-toggle="tooltip" title="Editar titulo"><span class="fa fa-cog"></span></a>
                                </td>
                                <td class="tw:text-center">{{$profesor->nombre }}      </td>
                                <td class="tw:text-center">{{$profesor->cedula}}<a  class="btn_edit_cedula tw:float-left" data-id_personal="{{$profesor->id_personal}}" data-toggle="tooltip" title="Editar cedula del profesor"><span class="fa fa-cog"></span></a>
                                </td>
                            </tr>
                        @endforeach



                        </tbody>
                    </table>
</div>
                </div>
            </div>
        </div>
        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <x-panel.encabezado titulo="TITULOS DE LOS PROFESORES" :migas="['Titulación' => null]" />
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <p class="tw:text-center">Agregar titulo <button data-toggle="modal"  data-tooltip="true" data-placement="left" title="Agregar titulo" data-target="#modal_agregar_titulo" type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
                            <span class="fa fa-plus" aria-hidden="true"></span>
                        </button></p>

                </div>
            </div>

            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="tabla_titulo" class="tw-tabla tw-tabla-bordes" Style="background: white;" >
                        <thead>
                        <tr>
                            <th>ABREVIACIONES DE LOS TITULOS</th>

                        </tr>
                        </thead>
                        <tbody>

                        @foreach($abreviaciones as $abreviacion)
                            <tr>
                                <td class="tw:text-center">{{$abreviacion->titulo }}           </td>
                            </tr>
                        @endforeach



                        </tbody>
                    </table>
</div>
                </div>
            </div>
        </div>
    </div>
   {{--agregar titulo--}}
    <x-panel.modal id="modal_agregar_titulo" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="exampleModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90" id="exampleModalLabel">Agregar abreviación del titulo</h4>
                </div>
                <div class="tw-modal-cuerpo">

                    <form id="form_agregar_titulo" class="" action="{{url("/titulo/agregar_titulo/")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                  <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                      <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                          <div class="tw:mb-4">
                              <label for="licencia">Nombre del Titulo</label>
                              <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="nombre_titulo" name="nombre_titulo"  onkeyup="javascript:this.value=this.value.toUpperCase();" />
                          </div>
                          <br>
                      </div>

                  </div>


                    </form>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <button id="guardar_titulo"  class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" >Guardar</button>
                    </div>
                </div>
            
        
    </x-panel.modal>
    {{--fin de agregar titulo--}}
{{--editar abreviacion de titulo--}}
    <x-panel.modal id="modal_editar_titulo_profesor" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Editar titulo de profesor</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_editar_titulo_profesor" class="" action="{{url("/titulacion/guardar_editar_titulo_profesor/")}}" role="form" method="POST" >
                        {{ csrf_field() }}

                        <div id="contenedor_editar_titulo_profesor">

                        </div>


                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_editar_titulo_profesor" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Modificar</button>

                </div>
            
        
    </x-panel.modal>
    {{--editar cedula  del profesor--}}
    <x-panel.modal id="modal_editar_cedula_profesor" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Editar titulo de profesor</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_editar_cedula_profesor" class="" action="{{url("/titulacion/guardar_editar_cedula_profesor/")}}" role="form" method="POST" >
                        {{ csrf_field() }}

                        <div id="contenedor_editar_cedula_profesor">

                        </div>


                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_editar_cedula_profesor" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Modificar</button>

                </div>
            
        
    </x-panel.modal>

    <script type="text/javascript">



        $(document).ready(function() {
            $('#tabla_alumnos').DataTable();
            $('#tabla_titulo').DataTable();
        } );
        $("#tabla_profesores").on('click','.btn_edit_titulo',function(){
            var id_abreviacion_prof=$(this).data('id_abreviacion_prof');
            $.get("/titulacion/editar_titulo_profesor/"+id_abreviacion_prof,function (request) {
                $("#contenedor_editar_titulo_profesor").html(request);
                $("#modal_editar_titulo_profesor").modal('show');
            });
        });

        $("#tabla_profesores").on('click','.btn_edit_cedula',function(){
            var id_personal=$(this).data('id_personal');

            $.get("/titulacion/edita_cedula/"+id_personal,function (request) {
                $("#contenedor_editar_cedula_profesor").html(request);
                $("#modal_editar_cedula_profesor").modal('show');
            });
        });

        $("#guardar_titulo").click(function (){
            var nombre_titulo = $("#nombre_titulo").val();
            if(nombre_titulo !=''){
                $("#form_agregar_titulo").submit();
                $("#guardar_titulo").attr("disabled", true);
                swal({
                    type: "success",
                    title: "Registro exitoso",
                    showConfirmButton: false,
                    timer: 1500
                });
            }else{
                swal({
                    position: "top",
                    type: "error",
                    title: "Ingresa la abreviación del titulo",
                    showConfirmButton: false,
                    timer: 3500
                });
            }
        });
        $("#guardar_editar_titulo_profesor").click(function (){
            $("#form_editar_titulo_profesor").submit();
            $("#guardar_editar_titulo_profesor").attr("disabled", true);
        });
        $("#guardar_editar_cedula_profesor").click(function (){
            $("#form_editar_cedula_profesor").submit();
            $("#guardar_editar_cedula_profesor").attr("disabled", true);
        });



    </script>

</div>
@endsection