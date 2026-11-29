@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">
    <main>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <p>
                    <span class="fa fa-arrow-right"></span>
                    <a href="{{url("/titulacion/autorizar_jurado_estudiantes")}}">Programas de Estudios</a>
                    <span class="fa fa-chevron-right"></span>
                    <span>Autorización de Jurado de titulación </span>

                </p>
                <br>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <x-panel.encabezado titulo="Autorización de Jurado de titulación ({{ $carrera->nombre }})" :migas="['Titulación' => null]" />
            </div>

            <div class="tw:w-full tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:lg:w-11/12 tw:lg:ml-[8.3333%] tw:px-2">
                <ul class="tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800">
                    <li class="active"><a href="#">Autorizar jurado de titulación</a>
                    </li>
                    <li>
                        <a href="{{ url('/titulacion/proceso_modificacion_jurado/'.$id_carrera ) }}" >En proceso de modificación</a>
                    </li>
                    <li>
                        <a href="{{ url('/titulacion/autorizados_jurado/'.$id_carrera ) }}" >Estudiantes con jurado autorizado</a>
                    </li>




                </ul>

                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="uno">

                        <div class="tw:w-full tw:lg:w-full tw:px-2">
                            <br>

                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" Style="background: white;" id="tabla_revicion">
                                <thead>
                                <tr>
                                    <th>No. CUENTA</th>
                                    <th>NOMBRE DE ALUMNO(A)</th>
                                    <th>CARRERA</th>
                                    <th>CORREO ELECTRONICO</th>
                                    <th>TELEFONO</th>
                                    <th>ACCIÓN</th>



                                </tr>
                                </thead>
                                <tbody>

                                @foreach($alumnos_autorizar_jurado as $alumno)
                                    <tr>
                                        <th>{{$alumno->no_cuenta }}</th>
                                        <td>{{$alumno->apaterno }} {{$alumno->amaterno }} {{$alumno->nombre_al }} </td>
                                        <td>{{$alumno->carrera}}</td>
                                        <td>{{$alumno->correo_electronico}}</td>
                                        <td>{{$alumno->telefono}}</td>
                                        @if($alumno->id_estado_enviado == 1)
                                            <td>
                                                <a class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="{{asset('/titulacion/revisar_jurado_estudiante/'.$alumno->id_alumno)}}" >Autorizar</a>
                                            </td>
                                        @endif
                                        @if($alumno->id_estado_enviado == 3)
                                            <td>
                                                <a class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="{{asset('/titulacion/revisar_jurado_estudiante/'.$alumno->id_alumno)}}" >Autorizar modificación</a>
                                            </td>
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

        </div>

        <script type="text/javascript">
            $(document).ready(function() {
                $('#tabla_revicion').DataTable();



            });
        </script>

    </main>

</div>
@endsection