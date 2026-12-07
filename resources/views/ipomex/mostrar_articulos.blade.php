@extends('layouts.panel')
@section('title', 'Ipomex')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <main class="tw:w-full tw:lg:w-full tw:px-2">

        <x-panel.encabezado titulo="Tabla general de IPOMEX" :migas="['IPOMEX' => null]" />
        <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Artículos y fracciones de la ley general y estatal con sus periodos de actualización.</p>

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

            <div class="tw:w-full tw:px-2">
                <x-panel.tarjeta titulo="Fracciones" sin-relleno class="tw:mb-6">
                    <div class="tw-tabla-contenedor tw:overflow-x-auto">
<table id="paginar_table" class="tw-tabla tw-tabla-rayas">
                    <thead>
                    <tr>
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
                    @foreach($articulos as $articulo)
                        <tr>
                            <?php   $denominacion_fraccion=$articulo->denominacion_fraccion; ?>
                            <?php   $periodo_ley_general=$articulo->periodo_ley_general; ?>
                            <?php   $observacion_inf_general=$articulo->observacion_inf_general; ?>
                            <?php   $periodo_actualizacion_general=$articulo->periodo_actualizacion_general; ?>

                            <td>{{ $articulo->articulo_general }} </td>
                            <td>{{ $articulo->fraccion_general }} </td>
                                <td>
                            @if($articulo->tiene_fra_general==0)
                                <a class="tw:text-brand-500 tw:hover:underline" target="_blank" href="{{asset($articulo->pdf_general)}}">Ver PDF</a>
                            @else
                                No tiene PDF
                            @endif
                                    <br>
                                @if($articulo->pdf_general_2 != "")
                                    <a class="tw:text-brand-500 tw:hover:underline" target="_blank" href="{{asset($articulo->pdf_general_2)}}">Ver PDF 2</a>
                                @else

                                @endif
                                </td>
                            <td>{{ $articulo->articulo_estatal }} </td>
                            <td>{{ $articulo->fraccion_estatal }} </td>
                                <td>
                            @if($articulo->tiene_fra_estatal==1)
                                <a class="tw:text-brand-500 tw:hover:underline" target="_blank" href="{{asset($articulo->pdf_general)}}"> Ver PDF</a>
                            @else
                                No tiene PDF
                            @endif

                                </td>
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
</div>
@endsection