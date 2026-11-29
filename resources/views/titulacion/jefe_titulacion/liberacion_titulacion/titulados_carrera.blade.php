@extends('layouts.panel')
@section('title', 'Titulacion')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <p>
                <span class="fa fa-arrow-right"></span>
                <a href="{{url("/titulacion/liberacion_titulado_carrera")}}">Programas de Estudios</a>
                <span class="fa fa-chevron-right"></span>
                <span>Estudiantes de Titulación </span>

            </p>
            <br>
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <x-panel.encabezado titulo="Ver titulados liberados (CARRERA: {{$carrera->nombre}})" :migas="['Titulación' => null]" />
        </div>
    </div>


            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="tabla_alumnos" class="tw-tabla tw-tabla-bordes" Style="background: white;" >
                        <thead>
                        <tr>
                            <th class="tw:text-center">NO. CUENTA</th>
                            <th class="tw:text-center">NOMBRE DEL ALUMNO</th>
                            <th class="tw:text-center">ACCIÓN</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($alumnos as $alumno)
                            <tr>
                                <td class="tw:text-center">{{$alumno->no_cuenta }} </td>
                                <td class="tw:text-center">{{$alumno->nombre_al }} {{ $alumno->apaterno }}  {{ $alumno->amaterno }}</td>
                                <td class="tw:text-center"><button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.location='{{ url('/titulacion/ver_datos_titulado/'.$alumno->id_alumno ) }}'">Ver Datos de la titulación</button></td>
                            </tr>
                        @endforeach



                        </tbody>
                    </table>
</div>
                </div>
            </div>

    <script>
        $(document).ready(function() {
            $('#tabla_alumnos').DataTable();
        });
    </script>

</div>
@endsection