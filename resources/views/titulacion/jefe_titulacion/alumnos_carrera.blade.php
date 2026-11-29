@extends('layouts.panel')
@section('title', 'Titulacion')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <p>
                <span class="fa fa-arrow-right"></span>
                <a href="{{url("/titulacion/registro_alumnos_titulacion")}}">Programas de Estudios</a>
                <span class="fa fa-chevron-right"></span>
                <span>Estudiantes de Titulación </span>

            </p>
            <br>
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <x-panel.encabezado titulo="Registrar alumnos para titulación (CARRERA: {{$carrera->nombre}})" :migas="['Titulación' => null]" />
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
                        <td><button type="button" class="agregar_alumno tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $alumno->id_alumno }}">Agregar</button></td>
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
                    <x-panel.encabezado titulo="Estudiantes registrados para Titulación" :migas="['Titulación' => null]" />
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-full tw:px-2">
            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="tabla_titulacion" class="tw-tabla tw-tabla-bordes" Style="background: white;" >
                <thead>
                <tr>
                    <th>NO. CUENTA</th>
                    <th>NOMBRE DEL O DE LA ESTUDIANTE</th>
                    <th>DESCUENTO</th>
                    <th>TELEFONO</th>
                    <th>VER DATOS COMPLETOS</th>
                    <th>EDITAR</th>
                    <th>ELIMINAR</th>
                </tr>
                </thead>
                <tbody>
                @foreach($registro_titulacion as $titulacion)
                    <tr>
                        <td>{{$titulacion->cuenta }} </td>
                        <td>{{$titulacion->nombre }} {{ $titulacion->apaterno }}  {{ $titulacion->amaterno }}</td>
                        <td>{{ $titulacion->tipo_desc }}</td>
                        <td>{{ $titulacion->telefono }}</td>
                        @if($titulacion->id_liberado )
                            <td><button type="button" class="ver_alumno tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $titulacion->id_descuento_alum }}">Ver datos</button></td>
                            <td>Ya entrego documentación</td>
                            <td>Autorizado(a)</td>
                            @else
                            <td><button type="button" class="ver_alumno tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $titulacion->id_descuento_alum }}">Ver datos</button></td>
                            <td><button type="button" class="editar_alumno tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $titulacion->id_descuento_alum }}">Editar</button></td>
                        <td><button type="button" class="eliminar_alumno tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $titulacion->id_descuento_alum }}">Eliminar</button></td>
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
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Agregar estudiante</h4>
                </div>
                <form id="form_agregar_alumno" class="" action="{{url("/titulacion/guardar_datos_alumno/")}}" role="form" method="POST" >
                    {{ csrf_field() }}
                <div class="tw-modal-cuerpo">

                    <div id="contenedor_agregar">
                    </div>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button  id="guardar_registro" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Guardar</button>
                </div>
                </form>
            
        
    </x-panel.modal>
    {{--Modal de editar--}}
    <x-panel.modal id="modal_editar" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Editar datos del o de la estudiante</h4>
                </div>
                <form id="form_editar_alumno" class="" action="{{url("/titulacion/guardar_edicion_datos_alumno/")}}" role="form" method="POST" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_editar">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="guardar_editar" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >guardar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>

    {{--Modal de eliminar--}}
    <x-panel.modal id="modal_eliminar" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Eliminar datos del o de la estudiante</h4>
                </div>
                <form id="form_eliminar_alumno" class="" action="{{url("/titulacion/eliminacion_edicion_datos_alumno/")}}" role="form" method="POST" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_eliminar">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="guardar_eliminar" type="button" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Aceptar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>
    {{--Modal ver--}}
    <x-panel.modal id="modal_ver_datos" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Ver datos registrados del o de la estudiante</h4>
                </div>
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_ver_datos">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                              </div>

            
        
    </x-panel.modal>
    <script type="text/javascript">



        $(document).ready(function() {
            $('#tabla_alumnos').DataTable();
            $('#tabla_titulacion').DataTable();
        } );
        $("#tabla_alumnos").on('click','.agregar_alumno',function(){
            var id_alumno=$(this).data('id');
            $.get("/titulacion/mostrar_datos_alumno/"+id_alumno,function (request) {
                $("#contenedor_agregar").html(request);
                $("#modal_agregar").modal('show');
            });
        });
        $("#guardar_registro").click(function(event) {
            var id_tipo_descuento = $("#id_tipo_descuento").val();
            var telefono = $("#telefono").val();
            var id_preparatoria = $("#id_preparatoria").val();
            var valoresAceptados = /^[0-9]+$/;
            if(id_tipo_descuento != null && telefono != ""  && id_preparatoria != null){
                if (telefono.match(valoresAceptados)) {
                    if(telefono.length == 10) {

                        $("#guardar_registro").attr("disabled", true);
                        $("#form_agregar_alumno").submit();

                        swal({
                            type: "success",
                            title: "Registro exitoso",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                    else{
                        swal({
                            position: "top",
                            type: "error",
                            title: "El numero de telefono es incorrecto",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                }else{
                    swal({
                        position: "top",
                        type: "error",
                        title: "El numero de telefono es incorrecto",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }
            }else{
                swal({
                    position: "top",
                    type: "error",
                    title: "Campo(s) vacio(s)",
                    showConfirmButton: false,
                    timer: 3500
                });
            }
        });
        $("#tabla_titulacion").on('click','.ver_alumno',function(){
            var id_descuento_alum = $(this).data('id');
            $.get("/titulacion/ver_datos_alumno/"+id_descuento_alum,function (request) {
                $("#contenedor_ver_datos").html(request);
                $("#modal_ver_datos").modal('show');
            });

        });
        $("#tabla_titulacion").on('click','.editar_alumno',function(){
            var id_descuento_alum = $(this).data('id');
            $.get("/titulacion/editar_datos_alumno/"+id_descuento_alum,function (request) {
                $("#contenedor_editar").html(request);
                $("#modal_editar").modal('show');
            });

        });
        $("#tabla_titulacion").on('click','.eliminar_alumno',function(){
            var id_descuento_alum = $(this).data('id');
            $.get("/titulacion/eliminar_datos_alumno/"+id_descuento_alum,function (request) {
                $("#contenedor_eliminar").html(request);
                $("#modal_eliminar").modal('show');
            });

        });
        $("#guardar_editar").click(function(event) {

                $("#form_editar_alumno").submit();
                $("#guardar_editar").attr("disabled", true);
            swal({
                type: "success",
                title: "Registro exitoso",
                showConfirmButton: false,
                timer: 1500
            });

        });
        $("#guardar_eliminar").click(function(event) {

            $("#form_eliminar_alumno").submit();
            $("#guardar_eliminar").attr("disabled", true);
            swal({
                type: "success",
                title: "Eliminación exitosa",
                showConfirmButton: false,
                timer: 1500
            });

        });

    </script>

</div>
@endsection