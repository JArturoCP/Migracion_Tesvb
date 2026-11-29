@extends('layouts.panel')
@section('title', 'titulacion')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">
    <main class="tw:w-full tw:lg:w-full tw:px-2">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <p>
                    <span class="fa fa-arrow-right"></span>
                    <a href="{{url("/titulacion/formulario_datos_titulado/inicio/carrera")}}">Programas de Estudios</a>
                    <span class="fa fa-chevron-right"></span>
                    <span>Autorización de titulaciones </span>

                </p>
                <br>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-5/12 tw:lg:ml-[25%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                        <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center"> </h3>
                        <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Autorización de titulaciones<br> ({{ $carrera->nombre }})</h3>
                    </div>
                </div>
            </div>

        </div>

        <div class="tw:w-full tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:lg:w-11/12 tw:lg:ml-[8.3333%] tw:px-2">
            <ul class="tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800">
                <li>
                    <a href="{{ url('/titulacion/autorizar_titulacion_alumnos/'.$id_carrera ) }}" >Estudiantes para autorizar titulación</a></li>
                <li>
                    <a href="{{ url('/titulacion/alumnos_registrar_datos_dep/'.$id_carrera ) }}" >Estudiantes autorizados para agregar datos</a>
                </li>
                <li class="active"><a href="#">Estudiantes titulados</a>
                </li>





            </ul>
            <p>
                <br>
            </p>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="tabla_envio" class="table-resposive tw-tabla tw-tabla-bordes">
                    <thead>
                    <tr>
                        <th>No. cuenta</th>
                        <th>Nombre del estudiante</th>
                        <th>Correo electronico</th>
                        <th>Telefono</th>
                          <th>Acción</th>
                        <th>Acción</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($datos_alum as $dato)
                        <tr>
                            <td>{{$dato['cuenta']}}</td>
                            <td>{{$dato['nombre']}}</td>
                            <td>{{$dato['correo_electronico']}}</td>
                            <td>{{$dato['telefono']}}</td>

                            <td><button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.location='{{ url('/titulacion/formulario_datos_titulado_autorizado/dato_alumno/'.$dato['id_alumno'] ) }}'">Ver datos autorizados</button>
                                </td>
                            <td><button class="liberar_alumno tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{ $dato['id_alumno'] }}">Liberar titulado</button>
                            </td>
                        </tr>

                    @endforeach
                    </tbody>
                </table>
</div>
            </div>
        </div>


    </main>
    {{--Modal de agregar--}}
    <x-panel.modal id="modal_liberar_alumno" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Liberar titulado</h4>
                </div>
                <form id="form_agregar_alumno" class="" action="{{url("/titulacion/guardar_liberacion_alumno/")}}" role="form" method="POST" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_liberar_alumno">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button  id="guardar_registro" type="submit" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Aceptar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#tabla_envio").DataTable( {
                "order": [[ 3, "desc" ]]
            } );
                $("#tabla_envio").on('click','.liberar_alumno',function (){
                var id_alumno=$(this).attr('id');
                $.get("/titulacion/liberacion_alumno/"+id_alumno,function (request) {
                    $("#contenedor_liberar_alumno").html(request);
                    $("#modal_liberar_alumno").modal('show');
                });
                });
            $("#tabla_envio").on('click','.edita',function(){
                var idof=$(this).attr('id');

                $.get("/oficios/mostrar/"+idof,function (request) {
                    $("#contenedor_mostrar").html(request);
                    $("#modal_mostrar").modal('show');
                });
            });


        });
    </script>
</div>
@endsection