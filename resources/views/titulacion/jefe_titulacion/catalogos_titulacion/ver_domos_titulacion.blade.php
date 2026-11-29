@extends('layouts.panel')
@section('title', 'Titulacion')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <main class="tw:w-full tw:lg:w-full tw:px-2">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <p>
                    <span class="fa fa-arrow-right"></span>
                    <a href="{{url("/titulacion/reg_catalogo_tomos_titulo")}}">Tomos</a>
                    <span class="fa fa-chevron-right"></span>
                    <span>Tomo de folios de titulos </span>

                </p>
                <br>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                        <h2 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Tomo de folios de titulos</h2>
                        @if($catalogo->id_estado_tomo == 0 )
                        <h2 class="tw:text-center">Disponible </h2>
                            @elseif($catalogo->id_estado_tomo == 1 )
                                <h2 class="tw:text-center">Activo</h2>
                                @elseif($catalogo->id_estado_tomo == 2 )
                                    <h2 class="tw:text-center">Finalizado</h2>
                        @endif


                        <h2 class="tw:text-center">Del: {{ $catalogo->abreviacion }}{{ $catalogo->numero_inicial }} al {{ $catalogo->abreviacion }}{{ $catalogo->numero_final }}</h2>
                    </div>
                </div>
            </div>
        </div>


        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="paginar_table" class="table-resposive tw-tabla tw-tabla-bordes">
                    <thead>
                    <tr>
                        <th>Numero</th>
                        <th>Número del titulo</th>
                        <th>Abreviatura del folio titulo</th>
                        <th>Estado del folio titulo</th>
                        <th>Nombre del estudiante</th>
                        <th>Tipo de titulación</th>
                        <th>Comentario</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $numero=0; ?>
                    @foreach($array_titulos  as $titulo)
                        <tr>
                            <?php $numero++; ?>
                            <td>{{ $numero }}</td>
                                <td>{{$titulo['numero_titulo']}} </td>
                                <td>{{$titulo['abreviatura_folio_titulo']}} <br>
                                    @if($catalogo->id_estado_tomo == 1 )
                                    <button class="editar_folio tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{ $titulo['id_numero_titulo'] }}"><i class="fa fa-cog"></i></button>
                                    @endif
                                </td>
                               @if($titulo['id_estado_numero_titulo'] == 0)
                                   <td class="tw:text-center">Disponible<br>
                                       @if($catalogo->id_estado_tomo == 1 )
                                       <button class="agregar_estudiante tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{ $titulo['id_numero_titulo'] }}">Agregar estudiante autorizado</button>
                                       @endif
                                   </td>
                                <td></td>
                                   <td></td>
                                   <td></td>
                                    @elseif($titulo['id_estado_numero_titulo'] == 1)
                                   <td class="tw:text-center" style="color: #1f6fb2">Autorizado<br>
                                       @if($catalogo->id_estado_tomo == 1 )
                                       <button class="editar_estado_folio_titulo tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{ $titulo['id_numero_titulo'] }}"><i class="fa fa-cog"></i></button>
                                       @endif
                                            </td>
                                    <td>No.cuenta:{{ $titulo['cuenta'] }} <br> Nombre del estudiante: {{ $titulo['nombre_alumno'] }}</td>
                                    @if($titulo['id_tipo_titulacion'] == 1)
                                        <td>Titulacion Integral</td>
                                    @else
                                        <td> Titulacion anterior 2010</td>
                                    @endif
                                @elseif($titulo['id_estado_numero_titulo'] == 2 || $titulo['id_estado_numero_titulo'] == 3 ||
                                    $titulo['id_estado_numero_titulo'] == 4 || $titulo['id_estado_numero_titulo'] == 5 || $titulo['id_estado_numero_titulo'] == 6)
                                    <td class="tw:text-red-600 tw:dark:text-red-400 tw:text-center">{{ $titulo['estado_numero_titulo'] }} </td>
                                    <td>No.cuenta:{{ $titulo['cuenta'] }} <br> Nombre del estudiante: {{ $titulo['nombre_alumno'] }}</td>
                                    @if($titulo['id_tipo_titulacion'] == 1)
                                        <td>Titulacion Integral</td>
                                    @else
                                        <td> Titulacion anterior 2010</td>
                                    @endif
                                    <td style="color: #942a25">{{ $titulo['comentario'] }}</td>

                                @endif

                        </tr>
                    @endforeach
                    </tbody>
                </table>
</div>
            </div>
        </div>

    </main>
    <x-panel.modal id="modal_editar_estado_folio_titulo" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <form class="" action="{{url("/titulo/guardar_modificacion_estado_titulo/")}}" role="form" method="POST" >
                    {{ csrf_field() }}
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar estado  del titulo del estudiante</h4>
                    </div>
                    <div id="contenedor_editar_estado_folio_titulo">


                    </div>

                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <input  type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" value="Guardar"/>
                    </div>
                </form>
            

        
    </x-panel.modal>
    <x-panel.modal id="modal_agregar_folio_titulo" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <form class="" id="form_guardar_estudiante" action="{{url("/titulo/guardar_agregar_folio_titulo/")}}" role="form" method="POST" >
                    {{ csrf_field() }}
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Registrar folio del titulo a estudiante</h4>
                    </div>
                    <div id="contenedor_agregar_folio_titulo">


                    </div>
                </form>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <button  id="guardar_datos" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" >Guardar</button>
                    </div>

            

        
    </x-panel.modal>
    <x-panel.modal id="modal_editar_folio_titulo" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <form class="" action="{{url("/titulo/guardar_modificacion_folio_titulo/")}}" role="form" method="POST" >
                    {{ csrf_field() }}
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar estado del folio del titulo</h4>
                    </div>
                    <div id="contenedor_editar_folio_titulo">


                    </div>

                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <input  type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" value="Guardar"/>
                    </div>
                </form>
            

        
    </x-panel.modal>


    <script type="text/javascript">
        $(document).ready( function() {
            $(".editar_estado_folio_titulo").click(function (){

                var id_numero_titulo=$(this).attr('id');

                $.get("/titulacion/estado_folio_titulo_editar/"+id_numero_titulo,function (request) {
                    $("#contenedor_editar_estado_folio_titulo").html(request);
                    $("#modal_editar_estado_folio_titulo").modal('show');
                });

            });

            $(".editar_folio").click(function (){
                var id_numero_titulo=$(this).attr('id');
                $.get("/titulacion/editar_folio_titulo_editar/"+id_numero_titulo,function (request) {
                    $("#contenedor_editar_folio_titulo").html(request);
                    $("#modal_editar_folio_titulo").modal('show');
                });

            });

            $(".agregar_estudiante").click(function (){
                var id_numero_titulo=$(this).attr('id');
                $.get("/titulacion/agregar_estudiante_folio_titulacion/"+id_numero_titulo,function (request) {
                    $("#contenedor_agregar_folio_titulo").html(request);
                    $("#modal_agregar_folio_titulo").modal('show');
                });

            });
            $(".crear_numeros_titulo").click(function (){
                var id_reg_domo =$(this).attr('id');
                $('#id_reg_domo').val(id_reg_domo);
                $('#modal_registrar_numero_titulo').modal('show');
            });
            $('#aceptar_registro').click(function (){
                $("#aceptar_registro").attr("disabled", true);
                swal({
                    type: "success",
                    title: "Registro exitoso",
                    showConfirmButton: false,
                    timer: 1500
                });
            });
            $('#guardar_datos').click(function (){
                var id_tipo_titulacion=$('#id_tipo_titulacion').val();
                if(id_tipo_titulacion == 1){
                    var id_alumno_integral=$('#id_alumno_integral').val();
                 if( id_alumno_integral != null){
                     $("#form_guardar_estudiante").submit();
                     $("#guardar_datos").attr("disabled", true);
                 }else{
                     swal({
                         position: "top",
                         type: "error",
                         title: "Selecciona estudiante",
                         showConfirmButton: false,
                         timer: 3500
                     });
                 }
                }
                else if(id_tipo_titulacion == 2)
                {
                    var id_alumno_anterior=$('#id_alumno_anterior').val();
                    if( id_alumno_anterior != null){
                        $("#form_guardar_estudiante").submit();
                        $("#guardar_datos").attr("disabled", true);
                    }else{
                        swal({
                            position: "top",
                            type: "error",
                            title: "Selecciona estudiante",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                }else{
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona tipo de titulación",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }


            });

        });
    </script>
</div>
@endsection