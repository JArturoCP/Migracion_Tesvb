@extends('layouts.panel')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <p>
                <span class="fa fa-arrow-right"></span>
                <a href="{{url("/titulacion/validacion_agregar_jurado/carreras")}}">Programas de Estudios</a>
                <span class="fa fa-chevron-right"></span>
                <span>Autorizacion de registrar jurado </span>

            </p>
            <br>
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <x-panel.encabezado titulo="Autorizacion de registrar jurado ( {{ $carrera->nombre }})" :migas="['Titulación' => null]" />
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                    <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Autorizar estudiantes</h3>
                </div>
                <div class="tw:p-5 tw:sm:p-6">
                    <div class="tw:w-full tw:lg:w-full tw:px-2">
                        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="table_autorizar" class="table-resposive tw-tabla tw-tabla-bordes">
                            <thead>
                            <tr>
                                <th>No. Cuenta</th>
                                <th>Nombre del alumno</th>
                                <th>Autorizar</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($autorizar_alumnos as $alumno)

                                <tr>
                                    <td>{{ $alumno->no_cuenta }} </td>
                                    <td>{{ $alumno->nombre_al }} {{ $alumno->apaterno }} {{ $alumno->amaterno }}</td>
                                    <td><button type="button" class="autorizar_reg_jurado tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $alumno->id_fecha_jurado_alumn }}">Autorizar</button></td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tw:w-full tw:lg:w-7/12 tw:px-2">
            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                    <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Estudiantes autorizados</h3>
                </div>
                <div class="tw:p-5 tw:sm:p-6">
                    <div class="tw:w-full tw:lg:w-full tw:px-2">
                        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="table_autorizados" class="table-resposive tw-tabla tw-tabla-bordes">
                            <thead>
                            <tr>
                                <th>No. Cuenta</th>
                                <th>Nombre del alumno</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($autorizados_alumnos as $alumno)

                                <tr>
                                    <td>{{ $alumno->no_cuenta }} </td>
                                    <td>{{ $alumno->nombre_al }} {{ $alumno->apaterno }} {{ $alumno->amaterno }}</td>
                                   </tr>
                            @endforeach

                            </tbody>
                        </table>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--Modal autorizar agregar jurado--}}
    <x-panel.modal id="modal_autorizar_agregar_jurado" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Autorizar los datos del estudiante registrados</h4>
                </div>
                <form id="form__autorizar_agregar_jurado" class="" action="{{url("/titulacion/guardar_autorizar_agregar_jurado/")}}" role="form" method="POST" enctype="multipart/form-data" >
                    {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">

                        <div id="contenedor_autorizar_agregar_jurado">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button   type="submit" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Aceptar</button>
                    </div>
                </form>
            
        
    </x-panel.modal>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#table_autorizar').DataTable();
            $('#table_autorizados').DataTable();
        } );
        $("#table_autorizar").on('click','.autorizar_reg_jurado',function(){
            var id_fecha_jurado_alumn=$(this).data('id');

            $.get("/titulacion/autorizacion_jurado_alumno/"+id_fecha_jurado_alumn,function (request) {
                $("#contenedor_autorizar_agregar_jurado").html(request);
                $("#modal_autorizar_agregar_jurado").modal('show');
            });
        });
    </script>

</div>
@endsection