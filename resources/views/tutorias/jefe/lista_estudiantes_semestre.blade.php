@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:md:w-10/12 tw:ml-[8.3333%] tw:px-2">
            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-brand-200 tw:bg-brand-50 tw:text-brand-700">
                <h3 class="tw:text-center"> Lista de asistencia del periodo {{ $nombre_periodo->periodo }}</h3>
                <h4 class="tw:text-center"> Carrera: {{ $nombre_periodo->carrera }}</h4>
                <h4 class="tw:text-center"> Grupo: {{ $datos_grupo->grup }}</h4>
                <p class="tw:text-center">   <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.open('{{ url('/tutorias/descargar_lista_asistenacia/'.$id_asigna_tutor ) }}')">Lista de asistencia</button></p>

            </div>
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:md:w-10/12 tw:ml-[8.3333%] tw:px-2">
            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes tw-tabla-compacta">
                <thead>
                <tr>
                    <th>NO.</th>
                    <th>NO. CTA</th>
                    <th>NOMBRE DEL ESTUDIANTE</th>
                </tr>
                </thead>
                <tbody>
                <?php $i=1?>
                @foreach($estudiantes as $estudiante)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $estudiante->cuenta }}</td>
                    <td>{{ $estudiante->apaterno }} {{ $estudiante->amaterno }} {{ $estudiante->nombre }}</td>

                </tr>
                @endforeach

                </tbody>
            </table>
</div>
        </div>
    </div>

</div>
@endsection