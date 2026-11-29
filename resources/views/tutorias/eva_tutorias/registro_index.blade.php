@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">


    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:bg-sky-100 tw:dark:bg-sky-500/15 tw:text-white tw:text-center">
                <h4 >Estudiantes sin registro</h4>
                <h4 >Carrera: {{ $carrera->nombre }}</h4>
                <h5>Tutor: {{ $tutor->nombre }}</h5>
                <h5>Semestre: {{ $tutor->semestre }}</h5>
            </div>

        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <p></p>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <p></p>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="table-responsive-lg tw-tabla tw-tabla-bordes">
        <tr>
            <th>Nombre</th>
            <th>Numero de cuenta</th>
        </tr>
        @foreach ($alumnos_registro as $alumno)
            <tr>
                <td>{{$alumno->nombre}}</td>
                <td>{{$alumno->cuenta}}</td>
            </tr>
        @endforeach
    </table>
</div>
        </div>
    </div>

</div>
@endsection
