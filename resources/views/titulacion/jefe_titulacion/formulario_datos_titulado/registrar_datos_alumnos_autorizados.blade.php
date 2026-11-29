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
                <li class="active"><a href="#">Estudiantes autorizados para agregar datos</a>
                </li>
                <li>
                    <a href="{{ url('/titulacion/alumnos_autorizados_carrera/'.$id_carrera ) }}" >Estudiantes titulados</a>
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
                        <th>Imprimir acta de titulación</th>
                        <th>Acción</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $alumno)
                        <tr>
                            <td>{{$alumno->cuenta}}</td>
                            <td>{{$alumno->nombre}} {{$alumno->apaterno}} {{$alumno->amaterno}}</td>
                            <td>{{$alumno->correo_electronico}}</td>
                            <td>{{$alumno->telefono}}</td>
                                <td> <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:text-center tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.open('{{url('/titulacion/descargar_acta_titulacion/'.$alumno->id_alumno )}}')">Imprimir</button></td>

                            <td><button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.location='{{ url('/titulacion/formulario_registrar_datos_al_ti/'.$alumno->id_alumno) }}'">Registrar datos</button></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
</div>
            </div>
        </div>


    </main>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#tabla_envio").DataTable( {
                "order": [[ 3, "desc" ]]
            } );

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