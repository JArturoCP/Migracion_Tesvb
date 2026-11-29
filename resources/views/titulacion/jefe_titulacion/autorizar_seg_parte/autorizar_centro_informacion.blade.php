@extends('layouts.panel')
@section('title', 'Titulacion')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <x-panel.encabezado titulo="Autorizar entrega de PDF" :migas="['Titulación' => null]" />
        </div>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <x-panel.encabezado titulo="Estudiantes para autorizar" :migas="['Titulación' => null]" />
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
                            <th>OPCIÓN DE TITULACIÓN</th>
                            <th>REGISTRAR DATOS </th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($alumnos as $alumno)
                            <tr>
                                <td>{{$alumno->no_cuenta }} </td>
                                <td>{{$alumno->nombre_al }} {{ $alumno->apaterno }}  {{ $alumno->amaterno }}</td>
                                <td>{{$alumno->opcion_titulacion }} </td>
                                <td><button type="button" class="autorizar_alumno tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $alumno->id_reg_dato_alum }}">Registrar</button></td>
                            </tr>
                        @endforeach



                        </tbody>
                    </table>
</div>
                </div>
            </div>
        </div>

    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
                    <x-panel.encabezado titulo="Estudiantes enviar autorizacion" :migas="['Titulación' => null]" />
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
                            <th>OPCIÓN DE TITULACIÓN</th>
                            <th>ASESOR INTERNO</th>
                            <th>REVISOR INTERNO</th>
                            <th>VER PDF</th>
                            <th>EDITAR DATOS</th>
                            <th>AUTORIZAR</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($reg_titulacion as $titulacion)
                            <tr>
                                <td>{{$titulacion['no_cuenta'] }} </td>
                                <td>{{$titulacion['nombre']}}</td>
                                <td>{{$titulacion['opcion_titulacion']}}</td>
                                <td>{{$titulacion['presidente']}}</td>
                                <td>{{$titulacion['secretario']}}</td>
                                @if($titulacion['estado_archivo'] == 1)
                                <td> <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:text-center tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.open('{{url('/titulacion/'.$titulacion['pdf_reporte_titulacion'])}}')">Ver Documento </button></td>
                                @else
                                    <td>No nesecita PDF</td>
                                @endif
                                    @if($titulacion['id_enviado_biblioteca']  == 0)
                                    <td><button type="button" class="editar_reporte tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $titulacion['id_alumno'] }}">Editar</button></td>
                                @else
                                    <td></td>
                                    <td></td>
                                @endif
                                @if($titulacion['id_enviado_biblioteca']  == 0)
                                    <td><button type="button" class="enviar_reporte tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $titulacion['id_alumno'] }}">Autorizar</button></td>
                                @else
                                    <td> Autorizado correctamente</td>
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
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Registrar estudiante</h4>
                </div>
                <form id="form_autorizacion" class="" action="{{url("/titulacion/autorizar_estudiante/")}}" role="form" method="POST" enctype="multipart/form-data" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_agregar">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="guardar_autorizacion" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Guardar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>

    {{--Modal de modificar--}}
    <x-panel.modal id="modal_modificar_reporte" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Editar estudiante</h4>
                </div>
                <form id="form_modificacion_reporte" class="" action="{{url("/titulacion/modificar_datos_estudiante/")}}" role="form" method="POST" enctype="multipart/form-data" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_modificar_reporte">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="guardar_modificacion_reporte" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Guardar modificación</button>
                    </div>
                </form>
            
        
    </x-panel.modal>
    {{--Modal enviar--}}
    <x-panel.modal id="modal_enviar_reporte" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Autorizar los datos del estudiante registrados</h4>
                </div>
                <form id="form_enviar_reporte" class="" action="{{url("/titulacion/guardar_enviar_datos_estudiante_informacion/")}}" role="form" method="POST" enctype="multipart/form-data" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_enviar_reporte">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="aceptar_envio_reporte" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Aceptar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#tabla_alumnos').DataTable();
            $('#tabla_titulacion').DataTable();
        } );
        $("#tabla_alumnos").on('click','.autorizar_alumno',function(){
            var id_reg_dato_alum=$(this).data('id');

            $.get("/titulacion/mostrar_datos_alumno_informacion/"+id_reg_dato_alum,function (request) {
                $("#contenedor_agregar").html(request);
                $("#modal_agregar").modal('show');
            });
        });
        $("#guardar_autorizacion").click(function(event) {

            var presidente = $("#presidente").val();
            var secretario = $("#secretario").val();
            var estado_archivo = $("#estado_archivo").val();
            if(presidente != null){
                if(secretario != null){
                   /* if(id_opcion_titulacion == 7){
                        $("#form_autorizacion").submit();
                        $("#guardar_autorizacion").attr("disabled", true);
                        swal({
                            type: "success",
                            title: "Registro exitoso",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }else{*/
                    if(estado_archivo == 1){
                        var file = $("#file").val();
                        if(file == ''){
                            swal({
                                position: "top",
                                type: "error",
                                title: "Selecciona el PDF del documento",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }else{

                            $("#form_autorizacion").submit();
                            $("#guardar_autorizacion").attr("disabled", true);
                            swal({
                                type: "success",
                                title: "Registro exitoso",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    }else{

                        $("#form_autorizacion").submit();
                        $("#guardar_autorizacion").attr("disabled", true);
                        swal({
                            type: "success",
                            title: "Registro exitoso",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }

                }else{
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona revisor interno",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            }else{
                swal({
                    position: "top",
                    type: "error",
                    title: "Selecciona asesor interno",
                    showConfirmButton: false,
                    timer: 1500
                });
            }





        });
        $("#tabla_titulacion").on('click','.editar_reporte',function(){
            var id_alumno = $(this).data('id');
            $.get("/titulacion/editar_reporte_titulacion/"+id_alumno,function (request) {
                $("#contenedor_modificar_reporte").html(request);
                $("#modal_modificar_reporte").modal('show');
            });

        });
        $("#tabla_titulacion").on('click','.enviar_reporte',function(){
            var id_alumno = $(this).data('id');
            $.get("/titulacion/enviar_reporte_titulacion/"+id_alumno,function (request) {
                $("#contenedor_enviar_reporte").html(request);
                $("#modal_enviar_reporte").modal('show');
            });

        });

        $("#guardar_modificacion_reporte").click(function(event) {

            var presidente = $("#presidente").val();
            var secretario = $("#secretario").val();
            var id_opcion_titulacion = $("#id_opcion_titulacion").val();
            var estado_archivo = $("#estado_archivo").val();
            if(presidente != null){
                if(secretario != null){
                    if(estado_archivo == 0){
                        $("#form_modificacion_reporte").submit();
                        $("#guardar_modificacion_reporte").attr("disabled", true);
                        swal({
                            type: "success",
                            title: "Registro exitoso",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }else{
                        var file = $("#file").val();
                        if(file == ''){
                            swal({
                                position: "top",
                                type: "error",
                                title: "Selecciona el PDF del documento",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }else{

                            $("#form_modificacion_reporte").submit();
                            $("#guardar_modificacion_reporte").attr("disabled", true);
                            swal({
                                type: "success",
                                title: "Modificación exitosa",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    }
                }else{
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona revisor interno",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            }else{
                swal({
                    position: "top",
                    type: "error",
                    title: "Selecciona asesor interno",
                    showConfirmButton: false,
                    timer: 1500
                });
            }


        });
        $("#aceptar_envio_reporte").click(function(event) {
            $("#form_enviar_reporte").submit();
            $("#aceptar_envio_reporte").attr("disabled", true);
            swal({
                type: "success",
                title: "Aceptación exitosa",
                showConfirmButton: false,
                timer: 1500
            });


        });

    </script>

</div>
@endsection