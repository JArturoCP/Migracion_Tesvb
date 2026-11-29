@extends('layouts.panel')
@section('title', 'Calificaciones de Ingles')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">
  <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                    <x-panel.encabezado titulo="Boleta de Calificaciones del Periodo {{$periodo->periodo_ingles}} Nombre de la Carrera {{$mostrar_carreras->nombre}}" :migas="['Inglés' => null]" />
                </div>

                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
      <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="table_calificacion_coordinador" class="tw-tabla tw-tabla-bordes tw:text-center" style="table-layout: fixed">
                    <thead>
                    <tr>
                        <th class="tw:text-center tw:text-gray-800 tw:dark:text-white/90">No. Cuenta</th>
                        <th class="tw:text-center tw:text-gray-800 tw:dark:text-white/90">Nombre Completo</th>
                        <th class="tw:text-center tw:text-gray-800 tw:dark:text-white/90">Boleta de PDF</th>
                    </tr>
                    </thead>
                    <tbody>
                     @foreach($alumnos_cal as $alumnos_calificacion)
                     <tr>
                       <td>{{$alumnos_calificacion->cuenta}}</td>
                       <td>{{$alumnos_calificacion->nombre}} {{$alumnos_calificacion->apaterno}} {{$alumnos_calificacion->amaterno}}</td>
                       <td><button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.open('{{url('/ingles/imprimir_calificacion_ingles_alumno/'.$alumnos_calificacion->id_alumno)}}')">
                              <strong class="tw:text-white"><b>Imprimir Boleta</b></strong>
                      </button></td>
                     </tr>
                     @endforeach
                    </tbody>
                </table>
</div>
      </div>
      </div>

         <x-panel.modal id="modal_mostrar" tamano="sm" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                </div>
                <div class="tw-modal-cuerpo">
                    <div id="contenedor_mostrar">
                    </div>
                </div>
            
        
    </x-panel.modal>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#table_calificacion_coordinador').DataTable( {

            } );

        });
    </script>
</div>
@endsection