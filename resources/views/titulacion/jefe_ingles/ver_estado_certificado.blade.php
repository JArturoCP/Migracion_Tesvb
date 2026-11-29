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
                <a href="{{url("/titulacion/ver_certificado_ingles_carrera")}}">Programas de Estudios</a>
                <span class="fa fa-chevron-right"></span>
                <span>Estudiantes </span>

            </p>
            <br>
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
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
                            <th>ESTADO DEL ESTUDIANTE</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($array_alumnos as $alumno)
                            <tr>
                                <td>{{$alumno['cuenta'] }} </td>
                                <td>{{$alumno['nombre'] }} </td>
                                @if($alumno['estado_certificado'] == 0 )
                                    <td>No tiene registrado su certificado de ingles</td>
                                @else
                                    <td style="background: #3f9ae5">Certificado registrado</td>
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
    <script type="text/javascript">



        $(document).ready(function() {
            $('#tabla_alumnos').DataTable();
        } );

    </script>



</div>
@endsection