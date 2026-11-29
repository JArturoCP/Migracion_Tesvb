@extends('layouts.panel')
@section('title', 'Inicio')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">



    <main>


        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <x-panel.encabezado titulo="Solicitud de desempeño escolar" :migas="['Beca estímulo' => null]" />
            </div>

            <div class="tw:w-full tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:lg:w-11/12 tw:lg:ml-[8.3333%] tw:px-2">



                <!-- Nav tabs -->
                <ul class="tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800" role="tablist">
                    <li role="presentation" class="active"><a href="#uno" aria-controls="home" role="tab" data-toggle="tab">Autorizar </a></li>
                      <li role="presentation"><a href="#cuatro" aria-controls="dos" role="tab" data-toggle="tab">Rechazados </a></li>
                    <li role="presentation"><a href="#cinco" aria-controls="dos" role="tab" data-toggle="tab">Autorizados </a></li>
                    <li role="presentation"><a href="#seis" aria-controls="dos" role="tab" data-toggle="tab">Estudiantes vulnerables </a></li>



                </ul>

                <!-- Tab panes -->
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="uno">

                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">

                            </br></br></br>
                            <?php
                            $unidad = Session::get('id_unidad_admin');
                            ;

                            ?>
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" Style="background: white;" id="autorizar_escolares">
                                <thead>
                                <tr>
                                    <th>ESTADO DEL ESTUDIANTE</th>
                                    <th>No. CUENTA</th>
                                    <th>NOMBRE DE ALUMNO(A)</th>
                                    <th>CURP</th>
                                    <th>CARRERA</th>
                                    <th>DESCUENTO</th>
                                    <th>PROMEDIO</th>
                                    <th>SEMESTRE</th>
                                    @if($unidad == 5)
                                    <th>AUTORIZAR</th>
                                    <th>RECHAZAR</th>
                                        @endif
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($autorizar_profesionales as $autorizar_profesionales)
                                    <tr>
                                        @if($autorizar_profesionales->id_estado == 3)
                                            <th style="background: #6cb2eb">NORMAL</th>
                                        @elseif($autorizar_profesionales->id_estado == 2)
                                            <th style="background: #fbb450">CONDICIÓN DE DISCAPACIDAD</th>
                                        @elseif($autorizar_profesionales->id_estado == 1)
                                            <th style="background: #e4d354">MADRE DE FAMILIA</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th>{{$autorizar_profesionales->cuenta}}</th>
                                        <td>{{$autorizar_profesionales->nombre}} {{$autorizar_profesionales->apaterno}} {{$autorizar_profesionales->amaterno}}</td>
                                        <td>{{$autorizar_profesionales->curp_al}}</td>
                                        <td>{{$autorizar_profesionales->carrera}}</td>
                                        <td>{{$autorizar_profesionales->descuento}}</td>
                                        <td>{{$autorizar_profesionales->promedio}}</td>
                                        <td>{{$autorizar_profesionales->semestre}}</td>
                                        @if($unidad == 5)
                                        <td >

                                            <a  onclick="TesvbPost.ir('{{ url('/beca_estimulo/escolares/verificar_beca_profesionales/'.$autorizar_profesionales->id_autorizar.'/1' ) }}')" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm"><span class="fa fa-check-circle"  aria-hidden="true"></span>Autorizar</a>

                                        </td>
                                        <td >

                                            <a onclick="TesvbPost.ir('{{ url('/beca_estimulo/escolares/verificar_beca_profesionales/'.$autorizar_profesionales->id_autorizar.'/2' ) }}')" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm"><span class="fa fa-times-circle"  aria-hidden="true"></span>Rechazar</a>

                                        </td>
                                            @endif
                                    </tr>
                                @endforeach



                                </tbody>
                            </table>
</div>









                        </div>
                    </div>

                    <div role="tabpanel" class="tab-pane" id="cuatro">
                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">

                            </br></br></br>

                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" Style="background: white;" id="rechazados_profesionales">
                                <thead>
                                <tr>
                                    <th>ESTADO DEL ESTUDIANTE</th>
                                    <th>No. CUENTA</th>
                                    <th>NOMBRE DE ALUMNO(A)</th>
                                    <th>CURP</th>
                                    <th>CARRERA</th>
                                    <th>DESCUENTO</th>
                                    <th>PROMEDIO</th>
                                    <th>SEMESTRE</th>

                                </tr>
                                </thead>
                                <tbody>

                                @foreach($rechazados_profesionales as $rechazados_profesionales)
                                    <tr>
                                        @if($rechazados_profesionales->id_estado == 3)
                                            <th style="background: #6cb2eb">NORMAL</th>
                                        @elseif($rechazados_profesionales->id_estado == 2)
                                            <th style="background: #fbb450">CONDICIÓN DE DISCAPACIDAD</th>
                                        @elseif($rechazados_profesionales->id_estado == 1)
                                            <th style="background: #e4d354">MADRE DE FAMILIA</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th>{{$rechazados_profesionales->cuenta}}</th>
                                        <td>{{$rechazados_profesionales->nombre}} {{$rechazados_profesionales->apaterno}} {{$rechazados_profesionales->amaterno}}</td>
                                        <td>{{$rechazados_profesionales->curp_al}}</td>
                                        <td>{{$rechazados_profesionales->carrera}}</td>
                                        <td>{{$rechazados_profesionales->descuento}}</td>
                                        <td>{{$rechazados_profesionales->promedio}}</td>
                                        <td>{{$rechazados_profesionales->semestre}}</td>


                                    </tr>
                                @endforeach



                                </tbody>
                            </table>
</div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="cinco">
                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                            </br></br>
                            <p>   <a href="/solicitud/exportar_beca_cincuenta" class="tooltip-options link tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="tooltip" data-placement="top" title="Exportar a excel"><span class="oi oi-pencil"></span>Exportar a excel del 50 % de descuento</a>
                                <a href="/solicitud/exportar_beca_cien" class="tooltip-options link tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="tooltip" data-placement="top" title="Exportar a excel"><span class="oi oi-pencil"></span>Exportar a excel del 100% de descuento</a>

                            </p>

                            </br></br>

                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" Style="background: white;" id="autorizados_profesionales">
                                <thead>
                                <tr>
                                    <th>ESTADO DEL ESTUDIANTE</th>
                                    <th>No. CUENTA</th>
                                    <th>NOMBRE DE ALUMNO(A)</th>
                                    <th>CURP</th>
                                    <th>CARRERA</th>
                                    <th>DESCUENTO</th>
                                    <th>PROMEDIO</th>
                                    <th>SEMESTRE</th>
                                    <th>IMPRIMIR </th>

                                </tr>
                                </thead>
                                <tbody>

                                @foreach($autorizados_profesionales as $autorizados_profesionales)
                                    <tr>
                                        @if($autorizados_profesionales->id_estado == 3)
                                            <th style="background: #6cb2eb">NORMAL</th>
                                        @elseif($autorizados_profesionales->id_estado == 2)
                                            <th style="background: #fbb450">CONDICIÓN DE DISCAPACIDAD</th>
                                        @elseif($autorizados_profesionales->id_estado == 1)
                                            <th style="background: #e4d354">MADRE DE FAMILIA</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th>{{$autorizados_profesionales->cuenta}}</th>
                                        <td>{{$autorizados_profesionales->nombre}} {{$autorizados_profesionales->apaterno}} {{$autorizados_profesionales->amaterno}}</td>
                                        <td>{{$autorizados_profesionales->curp_al}}</td>
                                        <td>{{$autorizados_profesionales->carrera}}</td>
                                        <td>{{$autorizados_profesionales->descuento}}</td>
                                        <td>{{$autorizados_profesionales->promedio}}</td>
                                        <td>{{$autorizados_profesionales->semestre}}</td>
                                        <td> <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:text-center tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.open('{{ url('/beca_estimulo/academico_solicitud/'.$autorizados_profesionales->id_autorizar ) }}')">Imprimir</button></td>



                                    </tr>
                                @endforeach



                                </tbody>
                            </table>
</div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="seis">
                        <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">

<p><br><br></p>
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" Style="background: white;" id="">
                                <thead>
                                <tr>
                                    <th>ESTADO DEL ESTUDIANTE</th>
                                    <th>TOTAL DE ESTUDIANTES</th>


                                </tr>
                                </thead>
                                <tbody>


                                    <tr>
                                        <th>MADRE DE FAMILIA</th>
                                        <th>{{$total_madres}}</th>
                                    </tr>
                                    <tr>
                                        <th>TIENE ALGUNA DISCAPACIDAD</th>
                                        <th>{{$total_discapacidad}}</th>
                                    </tr>
                                    <tr>
                                        <th>TOTAL DE ESTUDIANTES</th>
                                        <th>{{$total_madres+$total_discapacidad}}</th>
                                    </tr>
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </main>
    <script type="text/javascript">
        $(document).ready(function() {


            $('#autorizar_escolares').DataTable(  );

            $('#rechazados_escolares').DataTable(  );
            $('#autorizar_profesionales').DataTable(  );
            $('#rechazados_profesionales').DataTable(  );
            $('#autorizados_profesionales').DataTable(  );



        });

    </script>
</div>
@endsection