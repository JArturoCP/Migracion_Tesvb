@extends('layouts.panel')
@section('title', 'Calificaciones de Ingles')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    @include('ingles.alumno_ingles.estilos')
    <main class="ingles-estudiante ingles-notas">
        <h1 class="ingles-titulo">Calificaciones del periodo {{$periodo->periodo_ingles}}</h1>
        @if($estado_calificacion_ingles == 0)
            <p class="ingles-aviso ingles-aviso--error">No hay calificaciones en este periodo.</p>
        @else
            <div class="ingles-tabs-notas tesvb-tabla-scroll">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="table_calificacion" class="tw-tabla tw-tabla-bordes tw:text-center">
                    <thead>
                    <tr>
                        <th scope="col">Skill</th>
                        <th scope="col">Grade</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php $promedio=0 ?>
                    @foreach($ver_estado_cal as $ver_estado_calicacion)
                        <tr>
                            <?php $promedio=$promedio+$ver_estado_calicacion->calificacion ?>
                            @if($ver_estado_calicacion->id_unidad == 1)
                            <td>Speaking</td>
                            @if($ver_estado_calicacion->calificacion<80)
                            <td class="ingles-nota-baja">{{$ver_estado_calicacion->calificacion}}</td>
                            @else
                            <td><b>{{$ver_estado_calicacion->calificacion}}</b></td>
                            @endif
                            @elseif($ver_estado_calicacion->id_unidad == 2)
                            <td>Writing</td>
                            @if($ver_estado_calicacion->calificacion<80)
                            <td class="ingles-nota-baja">{{$ver_estado_calicacion->calificacion}}</td>
                            @else
                            <td><b>{{$ver_estado_calicacion->calificacion}}</b></td>
                            @endif
                            @elseif($ver_estado_calicacion->id_unidad == 3)
                            <td>Reading</td>
                            @if($ver_estado_calicacion->calificacion<80)
                            <td class="ingles-nota-baja">{{$ver_estado_calicacion->calificacion}}</td>
                            @else
                            <td><b>{{$ver_estado_calicacion->calificacion}}</b></td>
                            @endif
                            @elseif($ver_estado_calicacion->id_unidad == 4)
                            <td>Listening</td>
                            @if($ver_estado_calicacion->calificacion<80)
                            <td class="ingles-nota-baja">{{$ver_estado_calicacion->calificacion}}</td>
                            @else
                            <td><b>{{$ver_estado_calicacion->calificacion}}</b></td>
                            @endif
                            @endif
                        </tr>
                    @endforeach
                    <tr><td><b>Promedio General</b></td><td><b>{{round($promedio/4)}}</b></td></tr>
                    </tbody>
                </table>
</div>
                <div class="ingles-acciones">
                    <button type="button" class="ingles-boton tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                             onclick="window.open('{{url('/ingles/imprimir_calificacion_ingles_alumno/'.$alumnoscal->id_alumno)}}')">
                                Imprimir boleta
                        </button>
                </div>
            </div>
        @endif
    </main>

</div>
@endsection
