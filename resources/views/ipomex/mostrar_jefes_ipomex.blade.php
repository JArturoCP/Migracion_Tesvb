@extends('layouts.panel')
@section('title', 'Ipomex')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">
    <main class="tw:w-full tw:lg:w-full tw:px-2">

        <x-panel.encabezado titulo="Fracciones por jefatura" :migas="['IPOMEX' => null]" />
        <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Fracciones de la ley general y estatal asignadas a cada jefe de departamento.</p>

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

            <div class="tw:w-full tw:px-2">
                <x-panel.tarjeta titulo="Fracciones asignadas" sin-relleno class="tw:mb-6">
                    <div class="tw-tabla-contenedor tw:overflow-x-auto">
<table id="tabla" class="tw-tabla tw-tabla-rayas">
                    <thead>
                    <tr>
                        <th>Nombre del jefe(a) del dep. o de la jefatura</th>
                        <th>Artículo ley general</th>
                        <th>Fracción</th>
                        <th>Consultar fracción art. general</th>
                        <th>Artículo ley estatal</th>
                        <th>Fracción</th>
                        <th>Consultar fracción art. ley  estatal</th>
                        <th>Denominación de la fracción</th>
                        <th>Periodo de actualización, pre aprobación y validación</th>
                        <th>Observaciones acerca de la información a publicar</th>
                        <th>Periodo de conservación</th>


                    </tr>
                    </thead>

                    <tbody>
                    @foreach($art_ipomex as $articulo)
                        <tr>
                            <?php   $denominacion_fraccion= $articulo->denominacion_fraccion; ?>
                            <?php   $periodo_ley_general=$articulo->periodo_ley_general; ?>
                            <?php   $observacion_inf_general=$articulo->observacion_inf_general; ?>
                            <?php   $periodo_actualizacion_general=$articulo->periodo_actualizacion_general; ?>
                            <td> {{ $articulo->nombre }} </td>
                            <td>{{ $articulo->articulo_general }} </td>
                            <td>{{ $articulo->fraccion_general }} </td>
                                <td>
                            @if($articulo->tiene_fra_general==0)
                               <a class="tw:text-brand-500 tw:hover:underline" target="_blank" href="{{asset($articulo->pdf_general)}}">Ver PDF </a><br>
                            @else
                                No tiene PDF
                            @endif
                                @if($articulo->pdf_general_2 != "")
                                    <a class="tw:text-brand-500 tw:hover:underline" target="_blank" href="{{asset($articulo->pdf_general_2)}}">Ver PDF 2</a>
                                @else

                                @endif
                            </td>
                            <td>{{ $articulo->articulo_estatal }} </td>
                            <td>{{ $articulo->fraccion_estatal }} </td>
                            @if($articulo->tiene_fra_estatal==1)
                                <td><a class="tw:text-brand-500 tw:hover:underline" target="_blank" href="{{asset($articulo->pdf_general)}}"> Ver PDF</a></td>
                            @else
                                <td>No tiene PDF </td>
                            @endif
                            <td>{{ $denominacion_fraccion }} </td>
                            <td> <textarea id="myTextarea">{{ $periodo_ley_general }} </textarea></td>
                            <td>{{  $observacion_inf_general }} </td>
                            <td><textarea id="myTextarea">{{$periodo_actualizacion_general}} </textarea></td>




                        </tr>
                    @endforeach
                    </tbody>
                </table>
</div>
                </x-panel.tarjeta>
            </div>
        </div>
    </main>
    <script type="text/javascript">
        $(document).ready(function() {


            $('#tabla').DataTable(  );





        });

    </script>
</div>
@endsection