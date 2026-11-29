@extends('layouts.panel')
@section('title', 'Certificado de Acreditación')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <x-panel.encabezado titulo="CARRERA: {{$carrera->nombre}}" :migas="['Titulación' => null]" />
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <p>
                <span class="fa fa-arrow-right"></span>
                <a href="{{url("/titulacion/ingles_carreras")}}">Programas de Estudios</a>
                <span class="fa fa-chevron-right"></span>
                <span>Estudiantes </span>

            </p>
            <br>
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <x-panel.encabezado titulo="Estudiantes de la carrera" :migas="['Titulación' => null]" />
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="tabla_alumnos" class="tw-tabla tw-tabla-bordes" Style="background: white;" >
                        <thead>
                        <tr>
                            <th>NO. CUENTA</th>
                            <th>NOMBRE DEL ALUMNO</th>
                            <th>AGREGAR</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($alumnos as $alumno)
                            <tr>
                                <td>{{$alumno->cuenta }} </td>
                                <td>{{$alumno->nombre }} {{ $alumno->apaterno }}  {{ $alumno->amaterno }}</td>
                                <td><button type="button" class="registrar_certificado tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $alumno->id_alumno }}">Agregar certificado</button></td>
                            </tr>
                        @endforeach



                        </tbody>
                    </table>
</div>
                </div>
            </div>
        </div>
        <div class="tw:w-full tw:lg:w-7/12 tw:px-2">
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <x-panel.encabezado titulo="Estudiantes con Certificado de Acreditación del Idioma Ingles" :migas="['Titulación' => null]" />
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="tabla_titulacion" class="tw-tabla tw-tabla-bordes" Style="background: white;" >
                        <thead>
                        <tr>
                            <th>NO. CUENTA</th>
                            <th>NOMBRE DEL ALUMNO</th>
                            <th>FECHA DE REGISTRO</th>
                            <th>VER</th>
                            <th>EDITAR</th>
                            <th>ELIMINAR</th>
                            <th>ENVIAR</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($registro_certificado as $registro)
                            <tr>
                                <td>{{$registro->cuenta }} </td>
                                <td>{{$registro->nombre }} {{ $registro->apaterno }}  {{ $registro->amaterno }}</td>
                                <td>{{ $registro->fecha_registro}}</td>
                                <td><a  target="_blank" href="{{asset('/certificado_ingles/'.$registro->pdf_certificado)}}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></td>
                                @if($registro->enviado == 0)
                                <td><button type="button" class="editar_certificado tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $registro->id_certificado_acreditacion }}">Editar</button></td>
                                <td><button type="button" class="eliminar_certificado tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $registro->id_certificado_acreditacion }}">Eliminar</button></td>
                                @else
                                    <td></td>
                                    <td></td>
                                    @endif
                                @if($registro->enviado == 0)
                                <td><button type="button" class="enviar_certificado tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $registro->id_certificado_acreditacion }}">Enviar</button></td>
                                @else
                                   <td> Se envio correctamente</td>
                                @endif
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
</div>
                </div>
            </div>
        </div>
    </div>
    {{--Modal de agregar--}}
    <x-panel.modal id="modal_agregar" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Agregar Certificado</h4>
                </div>
                <form id="form_agregar_certificado" class="" action="{{url("/titulacion/guardar_certificado_alumno/")}}" role="form" method="POST" enctype="multipart/form-data" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_agregar">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="guardar_certificado" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Guardar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>
    {{--Modal de editar--}}
    <x-panel.modal id="modal_editar_certificado" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Editar Datos del Alumno</h4>
                </div>
                <form id="form_modificar_certificado" class="" action="{{url("/titulacion/modificar_edicion_datos_alumno/")}}" role="form" method="POST" enctype="multipart/form-data" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_editar_certificado">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="guardar_editar_certificado" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Modificar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>

    {{--Modal de eliminar--}}
    <x-panel.modal id="modal_eliminar_certificado" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Eliminar Registro</h4>
                </div>
                <form id="form_eliminar_certificado" class="" action="{{url("/titulacion/eliminacion_certificado/")}}" role="form" method="POST" enctype="multipart/form-data" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_eliminar_certificado">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="guardar_eliminar_certificado" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Aceptar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>
    {{--Modal de enviar--}}
    <x-panel.modal id="modal_enviar_certificado" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Enviar Certificado de Acreditación de Idioma Ingles</h4>
                </div>
                <form id="form_enviar_certificado" class="" action="{{url("/titulacion/aceptar_envio_certificado/")}}" role="form" method="POST" enctype="multipart/form-data" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_enviar_certificado">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="guardar_enviar_certificado" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Aceptar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>
    <script type="text/javascript">



        $(document).ready(function() {
            $('#tabla_alumnos').DataTable();
            $('#tabla_titulacion').DataTable();
        } );
        $("#tabla_alumnos").on('click','.registrar_certificado',function(){
            var id_alumno=$(this).data('id');
            $.get("/titulacion/agregar_certificado/"+id_alumno,function (request) {
                $("#contenedor_agregar").html(request);
                $("#modal_agregar").modal('show');
            });
        });
        $("#guardar_certificado").click(function(event) {
            var documento = $("#documento").val();
            if(documento != ""){
                $("#form_agregar_certificado").submit();
                $("#guardar_certificado").attr("disabled", true);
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
                    title: "Ingresar PDF con el Certificado de Acreditación",
                    showConfirmButton: false,
                    timer: 3500
                });
            }
        });
        $("#tabla_titulacion").on('click','.editar_certificado',function(){
            var id_certificado_acreditacion = $(this).data('id');
            $.get("/titulacion/editar_certificado/"+id_certificado_acreditacion,function (request) {
                $("#contenedor_editar_certificado").html(request);
                $("#modal_editar_certificado").modal('show');
            });

        });
        $("#tabla_titulacion").on('click','.eliminar_certificado',function(){
            var id_certificado_acreditacion = $(this).data('id');
            $.get("/titulacion/eliminar_certificado/"+id_certificado_acreditacion,function (request) {
                $("#contenedor_eliminar_certificado").html(request);
                $("#modal_eliminar_certificado").modal('show');
            });

        });
        $("#tabla_titulacion").on('click','.enviar_certificado',function(){
            var id_certificado_acreditacion = $(this).data('id');
            $.get("/titulacion/enviar_certificado/"+id_certificado_acreditacion,function (request) {
                $("#contenedor_enviar_certificado").html(request);
                $("#modal_enviar_certificado").modal('show');
            });

        });
        $("#tabla_titulacion").on('click','.eliminar_alumno',function(){
            var id_certificado_acreditacion = $(this).data('id');

        });
        $("#tabla_titulacion").on('click','.enviar_alumno',function(){
            var id_certificado_acreditacion = $(this).data('id');

        });
        $("#guardar_editar_certificado").click(function(event) {

            var documento = $("#documento").val();

            if(documento != ""){
                $("#form_modificar_certificado").submit();
                $("#guardar_editar_certificado").attr("disabled", true);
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
                    title: "Ingresar PDF con el Certificado de Acreditación",
                    showConfirmButton: false,
                    timer: 3500
                });
            }

        });

        $("#guardar_eliminar_certificado").click(function(event) {


                $("#form_eliminar_certificado").submit();
                $("#guardar_eliminar_certificado").attr("disabled", true);
                swal({
                    type: "danger",
                    title: "Eliminación exitosa",
                    showConfirmButton: false,
                    timer: 1500
                });
        });
        $("#guardar_enviar_certificado").click(function(event) {


            $("#form_enviar_certificado").submit();
            $("#guardar_enviar_certificado").attr("disabled", true);
            swal({
                type: "danger",
                title: "Envio correctamente",
                showConfirmButton: false,
                timer: 1500
            });
        });


    </script>

</div>
@endsection