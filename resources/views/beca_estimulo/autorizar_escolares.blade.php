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

                @if(count($autorizar_escolares) > 0)
                    <div class="tw:w-full tw:lg:w-full tw:px-2" style="margin-bottom: 15px">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                <strong><span class="fa fa-bolt"></span>
                                Validación automática por convocatoria</strong>
                            </div>
                            <div class="tw:p-5 tw:sm:p-6">
                                <p>
                                    Hay <strong>{{ count($autorizar_escolares) }}</strong>
                                    solicitud(es) pendiente(s) de revisión.
                                    Puedes validarlas automáticamente según los criterios
                                    de la convocatoria enero–julio 2026.
                                </p>  
                                <a href="{{ url('/beca_estimulo/escolares/auto_verificar') }}"
                                   class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                   onclick="return TNotify.confirmAction(event, this, '¿Validar automáticamente las {{ count($autorizar_escolares) }} solicitudes pendientes según la convocatoria? Esta acción no se puede deshacer.')">
                                    <span class="fa fa-bolt"></span>
                                    Validar automáticamente ({{ count($autorizar_escolares) }} pendientes)
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Mensaje de resultado de validación automática --}}
                @if(session('mensaje_auto'))
                    <div class="tw:w-full tw:lg:w-full tw:px-2">
                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-green-200 tw:bg-green-50 tw:dark:bg-green-500/15 tw:text-green-800 tw:dark:text-green-300 tw:relative tw:pr-10" role="alert">
                            <button type="button" class="tw:text-2xl tw:leading-none tw:text-gray-400 tw:hover:text-gray-700" data-dismiss="alert" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <strong><span class="fa fa-check-circle-o"></span> Listo.</strong>
                            {{ session('mensaje_auto') }}
                        </div>
                    </div>
                @endif

                <!-- Nav tabs -->
                <ul class="tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#uno" aria-controls="home" role="tab" data-toggle="tab">
                            Autorizar por la S. de S. E.
                            @if(count($autorizar_escolares) > 0)
                                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-sm tw:font-medium">{{ count($autorizar_escolares) }}</span>
                            @endif
                        </a>
                    </li>
                    <li role="presentation"><a href="#dos" aria-controls="dos" role="tab" data-toggle="tab">Rechazados por la S. de S. E.</a></li>
                    <li role="presentation"><a href="#tres" aria-controls="dos" role="tab" data-toggle="tab">Autorizar por la S. de E. P.</a></li>
                    <li role="presentation"><a href="#cuatro" aria-controls="dos" role="tab" data-toggle="tab">Rechazados por la S. de E. P.</a></li>
                    <li role="presentation"><a href="#cinco" aria-controls="dos" role="tab" data-toggle="tab">Autorizados por la S. de E. P.</a></li>
                </ul>

               
                <div class="tab-content">

                    {{-- ── TAB 1: PENDIENTES (S. de S. E.) ─────────────────── --}}
                    <div role="tabpanel" class="tab-pane active" id="uno">
                        <div class="tw:w-full tw:lg:w-9/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <br><br><br>
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" id="autorizar_escolares">
                                <thead>
                                    <tr>
                                        <th>ESTADO DEL ESTUDIANTE</th>
                                        <th>No. CUENTA</th>
                                        <th>NOMBRE DE ALUMNO(A)</th>
                                        <th>CURP</th>
                                        <th>CORREO</th>
                                        <th>CARRERA</th>
                                        <th>DESCUENTO</th>
                                        <th>PROMEDIO</th>
                                        <th>SEMESTRE</th>
                                        <th>AUTORIZAR</th>
                                        <th>RECHAZAR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($autorizar_escolares as $autorizar_escolar)
                                    <tr>
                                        @if($autorizar_escolar->id_estado == 3)
                                            <th style="background: #6cb2eb">NORMAL</th>
                                        @elseif($autorizar_escolar->id_estado == 2)
                                            <th style="background: #fbb450">CONDICIÓN DE DISCAPACIDAD</th>
                                        @elseif($autorizar_escolar->id_estado == 1)
                                            <th style="background: #e4d354">MADRE DE FAMILIA</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th>{{ $autorizar_escolar->cuenta }}</th>
                                        <td>{{ $autorizar_escolar->nombre }} {{ $autorizar_escolar->apaterno }} {{ $autorizar_escolar->amaterno }}</td>
                                        <td>{{ $autorizar_escolar->curp_al }}</td>
                                        <td>{{ $autorizar_escolar->correo_al }}</td>
                                        <td>{{ $autorizar_escolar->carrera }}</td>
                                        <td>{{ $autorizar_escolar->descuento }}</td>
                                        <td>{{ $autorizar_escolar->promedio }}</td>
                                        <td>{{ $autorizar_escolar->semestre }}</td>
                                        <td>
                                            <a onclick="TesvbPost.ir('{{ url('/beca_estimulo/escolares/verificar_beca/'.$autorizar_escolar->id_autorizar.'/1') }}')"
                                               class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm">
                                                <span class="fa fa-check-circle" aria-hidden="true"></span> Autorizar
                                            </a>
                                        </td>
                                        <td>
                                            <a onclick="TesvbPost.ir('{{ url('/beca_estimulo/escolares/verificar_beca/'.$autorizar_escolar->id_autorizar.'/2') }}')"
                                               class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm">
                                                <span class="fa fa-times-circle" aria-hidden="true"></span> Rechazar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>

                    {{-- ── TAB 2: RECHAZADOS (S. de S. E.) ─────────────────── --}}
                    <div role="tabpanel" class="tab-pane" id="dos">
                        <div class="tw:w-full tw:lg:w-9/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <br><br><br>
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" id="rechazados_escolares">
                                <thead>
                                    <tr>
                                        <th>ESTADO DEL ESTUDIANTE</th>
                                        <th>No. CUENTA</th>
                                        <th>NOMBRE DE ALUMNO(A)</th>
                                        <th>CURP</th>
                                        <th>CORREO</th>
                                        <th>CARRERA</th>
                                        <th>DESCUENTO</th>
                                        <th>PROMEDIO</th>
                                        <th>SEMESTRE</th>
                                        <th>MOTIVO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($rechazados_escolares as $rechazado)
                                    <tr>
                                        @if($rechazado->id_estado == 3)
                                            <th style="background: #6cb2eb">NORMAL</th>
                                        @elseif($rechazado->id_estado == 2)
                                            <th style="background: #fbb450">CONDICIÓN DE DISCAPACIDAD</th>
                                        @elseif($rechazado->id_estado == 1)
                                            <th style="background: #e4d354">MADRE DE FAMILIA</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th>{{ $rechazado->cuenta }}</th>
                                        <td>{{ $rechazado->nombre }} {{ $rechazado->apaterno }} {{ $rechazado->amaterno }}</td>
                                        <td>{{ $rechazado->curp_al }}</td>
                                        <td>{{ $rechazado->correo_al }}</td>
                                        <td>{{ $rechazado->carrera }}</td>
                                        <td>{{ $rechazado->descuento }}</td>
                                        <td>{{ $rechazado->promedio }}</td>
                                        <td>{{ $rechazado->semestre }}</td>
                                        <td class="tw:text-red-600 tw:dark:text-red-400">No cumple requisitos de convocatoria</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>

                    {{-- ── TAB 3: PENDIENTES (S. de E. P.) ─────────────────── --}}
                    <div role="tabpanel" class="tab-pane" id="tres">
                        <div class="tw:w-full tw:lg:w-9/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <br><br><br>
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" id="autorizar_profesionales">
                                <thead>
                                    <tr>
                                        <th>ESTADO DEL ESTUDIANTE</th>
                                        <th>No. CUENTA</th>
                                        <th>NOMBRE DE ALUMNO(A)</th>
                                        <th>CURP</th>
                                        <th>CORREO</th>
                                        <th>CARRERA</th>
                                        <th>DESCUENTO</th>
                                        <th>PROMEDIO</th>
                                        <th>SEMESTRE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($autorizar_profesionales as $ap)
                                    <tr>
                                        @if($ap->id_estado == 3)
                                            <th style="background: #6cb2eb">NORMAL</th>
                                        @elseif($ap->id_estado == 2)
                                            <th style="background: #fbb450">CONDICIÓN DE DISCAPACIDAD</th>
                                        @elseif($ap->id_estado == 1)
                                            <th style="background: #e4d354">MADRE DE FAMILIA</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th>{{ $ap->cuenta }}</th>
                                        <td>{{ $ap->nombre }} {{ $ap->apaterno }} {{ $ap->amaterno }}</td>
                                        <td>{{ $ap->curp_al }}</td>
                                        <td>{{ $ap->correo_al }}</td>
                                        <td>{{ $ap->carrera }}</td>
                                        <td>{{ $ap->descuento }}</td>
                                        <td>{{ $ap->promedio }}</td>
                                        <td>{{ $ap->semestre }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>

                    {{-- ── TAB 4: RECHAZADOS (S. de E. P.) ─────────────────── --}}
                    <div role="tabpanel" class="tab-pane" id="cuatro">
                        <div class="tw:w-full tw:lg:w-9/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <br><br><br>
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" id="rechazados_profesionales">
                                <thead>
                                    <tr>
                                        <th>ESTADO DEL ESTUDIANTE</th>
                                        <th>No. CUENTA</th>
                                        <th>NOMBRE DE ALUMNO(A)</th>
                                        <th>CURP</th>
                                        <th>CORREO</th>
                                        <th>CARRERA</th>
                                        <th>DESCUENTO</th>
                                        <th>PROMEDIO</th>
                                        <th>SEMESTRE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($rechazados_profesionales as $rp)
                                    <tr>
                                        @if($rp->id_estado == 3)
                                            <th style="background: #6cb2eb">NORMAL</th>
                                        @elseif($rp->id_estado == 2)
                                            <th style="background: #fbb450">CONDICIÓN DE DISCAPACIDAD</th>
                                        @elseif($rp->id_estado == 1)
                                            <th style="background: #e4d354">MADRE DE FAMILIA</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th>{{ $rp->cuenta }}</th>
                                        <td>{{ $rp->nombre }} {{ $rp->apaterno }} {{ $rp->amaterno }}</td>
                                        <td>{{ $rp->curp_al }}</td>
                                        <td>{{ $rp->correo_al }}</td>
                                        <td>{{ $rp->carrera }}</td>
                                        <td>{{ $rp->descuento }}</td>
                                        <td>{{ $rp->promedio }}</td>
                                        <td>{{ $rp->semestre }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>

                    {{-- ── TAB 5: AUTORIZADOS FINALES (S. de E. P.) ────────── --}}
                    <div role="tabpanel" class="tab-pane" id="cinco">
                        <div class="tw:w-full tw:lg:w-9/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <br><br><br>
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes" id="autorizados_profesionales">
                                <thead>
                                    <tr>
                                        <th>ESTADO DEL ESTUDIANTE</th>
                                        <th>No. CUENTA</th>
                                        <th>NOMBRE DE ALUMNO(A)</th>
                                        <th>CURP</th>
                                        <th>CORREO</th>
                                        <th>CARRERA</th>
                                        <th>DESCUENTO</th>
                                        <th>PROMEDIO</th>
                                        <th>SEMESTRE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($autorizados_profesionales as $apf)
                                    <tr>
                                        @if($apf->id_estado == 3)
                                            <th style="background: #6cb2eb">NORMAL</th>
                                        @elseif($apf->id_estado == 2)
                                            <th style="background: #fbb450">CONDICIÓN DE DISCAPACIDAD</th>
                                        @elseif($apf->id_estado == 1)
                                            <th style="background: #e4d354">MADRE DE FAMILIA</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th>{{ $apf->cuenta }}</th>
                                        <td>{{ $apf->nombre }} {{ $apf->apaterno }} {{ $apf->amaterno }}</td>
                                        <td>{{ $apf->curp_al }}</td>
                                        <td>{{ $apf->correo_al }}</td>
                                        <td>{{ $apf->carrera }}</td>
                                        <td>{{ $apf->descuento }}</td>
                                        <td>{{ $apf->promedio }}</td>
                                        <td>{{ $apf->semestre }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>

                </div>{{-- fin .tab-content --}}
            </div>
        </div>
    </main>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#autorizar_escolares').DataTable({ language: { emptyTable: 'No hay solicitudes pendientes.' } });
            $('#rechazados_escolares').DataTable({ language: { emptyTable: 'Sin rechazados.' } });
            $('#autorizar_profesionales').DataTable({ language: { emptyTable: 'Sin solicitudes en esta etapa.' } });
            $('#rechazados_profesionales').DataTable({ language: { emptyTable: 'Sin rechazados.' } });
            $('#autorizados_profesionales').DataTable({ language: { emptyTable: 'Sin autorizados finales aún.' } });
        });
    </script>

</div>
@endsection


