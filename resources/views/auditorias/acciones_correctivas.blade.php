@extends('layouts.panel')
@section('title', 'No conformidad y Acción Correctiva')
@include('partials.panel.recursos_app')
@section('content')
    <main class="tw-pantalla tw:w-full tw:lg:w-full tw:px-2">

        <form action="{{url("auditorias/notas_auditorias",$asignacion)}}" method="POST" enctype="multipart/form-data" id="save_accion">
            @csrf
            @method("PUT")

            @foreach($datos_nota as $datos)
                <input type="hidden" name="clasificacion" value="{{$datos->id_clasificacion}}">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[8.3333%] tw:px-2">
                        @if (session()->has('flash_notification.message'))
                            <x-panel.alerta class="tw:mb-4" :tipo="['success' => 'exito', 'danger' => 'error', 'warning' => 'advertencia'][session('flash_notification.level')] ?? 'info'">{!! session('flash_notification.message') !!}</x-panel.alerta>
                        @endif
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <nav aria-label="Ruta de navegación" class="tw:mb-5 tw:flex tw:flex-wrap tw:items-center tw:gap-x-2 tw:gap-y-1 tw:text-sm tw:text-gray-500">
                        <span class="fa fa-arrow-right tw:text-brand-500"></span>
                        <a class="tw:text-gray-500 tw:hover:text-brand-500 tw:dark:text-gray-400" href="{{url('/auditorias/notas_auditorias')}}">Notas Auditorías</a>
                        <span class="fa fa-chevron-right tw:text-[10px] tw:text-gray-400"></span>
                        <span class="tw:text-gray-800 tw:dark:text-white/90">No Conformidad y Acción Correctiva</span>
                    </nav>
                    <x-panel.encabezado titulo="No Conformidad y Acción Correctiva" />
                </div>
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
                        @foreach($datos_nota as $datos)
                            <div class="tw:w-full">
                                <!-- Sección de origen -->
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:mb-6">
                                    <div class="tw:w-full tw:lg:w-full tw:px-2">
                                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
                                            <div class="tw:p-5 tw:sm:p-6">
                                                <h5 class="tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">{{$datos->id_clasificacion==1?"La No Conformidad":"La oportunidad de mejora"}} proviene de: Auditoría Interna</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Sección de solicitud -->
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:mb-6">
                                    <div class="tw:w-full tw:lg:w-full tw:px-2">
                                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
                                            <div class="tw:border-b tw:border-gray-100 tw:px-5 tw:py-4 tw:bg-gray-50">
                                                <strong>SOLICITUD:</strong>
                                            </div>
                                            <div class="tw:p-5 tw:sm:p-6">
                                                <p class="tw:mb-2">{{$datos->resultado}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @endforeach
                                <!-- Sección de análisis -->
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:mb-6">
                                    <div class="tw:w-full tw:lg:w-full tw:px-2">
                                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
                                            <div class="tw:p-5 tw:sm:p-6">
                                                <label class="tw:mb-1.5 tw:block tw:text-sm tw:font-medium tw:text-gray-700 tw:dark:text-gray-400"><strong>Análisis de Datos (Técnica estadística utilizada):</strong></label>
                                                @if($asignacion->estado == 7)
                                                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" name="analisis" id="analisis">{{ old('analisis', $asignacion->analisis) }}</textarea>
                                                @else
                                                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" name="analisis" id="analisis"></textarea>
                                                @endif

                                                <div class="tw:flex tw:items-center tw:gap-2 tw:mt-4">
                                                    <input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="checkbox" name="viable" id="active_viable" {{$datos->id_clasificacion==1?"checked disabled":""}}>
                                                    <label class="tw:text-sm tw:text-gray-700" for="active_viable">Viable</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if($datos->id_clasificacion==1)
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" >
                                        <div class="tw:w-full tw:lg:w-full tw:px-2" id="cont_radio_requiere_accion">
                                            <label>Requiere Acción Correctiva</label><br>

                                            @if($asignacion->estado == 7)
                                                <input class="requiere_accion_correctiva tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="requiere_accion" id="requiere_accion_si" value="1"
                                                        {{ old('requiere_accion', $asignacion->requiere_accion) == 1 ? 'checked' : '' }}>
                                            @else
                                                <input class="requiere_accion_correctiva tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="requiere_accion" id="requiere_accion_si" value="1">
                                            @endif
                                            <label class="tw:text-sm tw:text-gray-700" for="requiere_accion_si">SI</label>

                                            @if($asignacion->estado == 7)
                                                <input class="requiere_accion_correctiva tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="requiere_accion" id="requiere_accion_no" value="0"
                                                        {{ old('requiere_accion', $asignacion->requiere_accion) == 0 ? 'checked' : '' }}>
                                            @else
                                                <input class="requiere_accion_correctiva tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="requiere_accion" id="requiere_accion_no" value="0">
                                            @endif
                                            <label class="tw:text-sm tw:text-gray-700" for="requiere_accion_no">NO</label>
                                        </div>

                                        <div class="tw:w-full tw:lg:w-full tw:px-2" id="cont_radio_requiere_correccion">
                                            <label>Requiere Corrección</label><br>

                                            @if($asignacion->estado == 7)
                                                <input class="requiere_correccion tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="requiere_correccion" id="requiere_correccion_si" value="1"
                                                        {{ old('requiere_correccion', $asignacion->requiere_correccion) == 1 ? 'checked' : '' }}>
                                            @else
                                                <input class="requiere_correccion tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="requiere_correccion" id="requiere_correccion_si" value="1">
                                            @endif
                                            <label class="tw:text-sm tw:text-gray-700" for="requiere_correccion_si">SI</label>

                                            @if($asignacion->estado == 7)
                                                <input class="requiere_correccion tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="requiere_correccion" id="requiere_correccion_no" value="0"
                                                        {{ old('requiere_correccion', $asignacion->requiere_correccion) == 0 ? 'checked' : '' }}>
                                            @else
                                                <input class="requiere_correccion tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="requiere_correccion" id="requiere_correccion_no" value="0">
                                            @endif
                                            <label class="tw:text-sm tw:text-gray-700" for="requiere_correccion_no">NO</label>
                                        </div>
                                    </div>
                                @endif

                                <div id="content_viable" {{--style="display:{{$datos->id_clasificacion==1?'block':'none'}};"--}}>
                                    @if($datos->id_clasificacion==1)
                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="cont_valid_accion_correctiva" style="display:none;">
                                            <div class="tw:w-full tw:lg:w-full tw:px-2" >
                                                <label>
                                                    Acción Correctiva a Realizar :
                                                </label>
                                                @if($asignacion->estado == 7)
                                                    <textarea cols="100" rows="5" name="accion_correctiva" id="accion_correctiva">{{ old('accion_correctiva', $asignacion->accion_correctiva ?? '') }}</textarea>
                                                @else
                                                    <textarea cols="100" rows="5" name="accion_correctiva" id="accion_correctiva"></textarea>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="cont_valid_reuiere_accion" style="display:none;">
                                            <div class="tw:w-full tw:lg:w-full tw:px-2" >
                                                <label>
                                                    Corrección a realizar :
                                                </label>
                                                @if($asignacion->estado == 7)
                                                    <textarea cols="100" rows="5" name="causa_raiz">{{ old('causa_raiz', $asignacion->causa_raiz ?? '') }}</textarea>
                                                @else
                                                    <textarea cols="100" rows="5" name="causa_raiz"></textarea>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    @php
                                        // 1. Acciones Correctivas (Tipo 1)
                                        /*$accionesPlan = \App\AudPlanAccion::where('id_responsable', $asignacion->id_responsable)
                                            ->where('tipo', 1)
                                            ->whereNull('deleted_at')->get();*/
                                         $accionesPlan = \App\AudPlanAccion::withTrashed() // <--- Agrega esto al principio
                                            ->where('id_responsable', $asignacion->id_responsable)
                                            ->where('tipo', 1)
                                            ->get();

                                        // 2. Correcciones (Tipo 2)
                                        /*$accionesCorreccion = \App\AudPlanAccion::where('id_responsable', $asignacion->id_responsable)
                                            ->where('tipo', 2)
                                            ->whereNull('deleted_at')->get();*/
                                          $accionesCorreccion = \App\AudPlanAccion::withTrashed() // <--- Agrega esto al principio
                                            ->where('id_responsable', $asignacion->id_responsable)
                                            ->where('tipo', 2)
                                            ->get();

                                        // 3. Oportunidades (Tipo 3)
                                        /*$accionesOportunidad = \App\AudPlanAccion::where('id_responsable', $asignacion->id_responsable)
                                            ->where('tipo', 3)
                                            ->whereNull('deleted_at')->get();*/
                                          $accionesOportunidad = \App\AudPlanAccion::withTrashed() // <--- Agrega esto al principio
                                            ->where('id_responsable', $asignacion->id_responsable)
                                            ->where('tipo', 3)
                                            ->get();
                                    @endphp
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="contenedor_plan_acciones" style="display:none;">
                                        <div class="tw:w-full tw:lg:w-11/12 tw:mb-4 tw:px-2 tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
                                            <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4 tw:sm:px-6 tw:sm:py-5">
                                                <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">{{$datos->id_clasificacion==1?"Plan de la Acción Correctiva":"Plan de implementación"}}</h3>
                                            </div>
                                            <div class="tw:p-5 tw:sm:p-6">
                                                @if($accionesPlan->count() > 0)
                                                    @foreach($accionesPlan as $accionPlan)
                                                        <div class="item_accion_plan tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                            <input type="hidden" name="id_plan_accion[]" value="{{$accionPlan->id_plan_acciones}}">
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="acciones">Acciones</label>
                                                                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" name="acciones_plan[]" id="acciones">{{$accionPlan->acciones}}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="id_personal_implementar">
                                                                        Responsable de la actividad
                                                                    </label>
                                                                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_implementar_plan[]" id="id_personal_implementar">
                                                                        @foreach($personas as $responsable)
                                                                            <option value="{{$responsable->id_personal}}" {{ $accionPlan->id_responsable_implantar == $responsable->id_personal ? 'selected' : '' }}>
                                                                                {{$responsable->nombre}}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <br>
                                                                <div class="tw:mb-4">
                                                                    <label for="id_personal_revisar">
                                                                        Responsable de revisar la eficacia de la actividad
                                                                    </label>
                                                                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_revisar_plan[]" id="id_personal_revisar">
                                                                        @foreach($personas as $responsable)
                                                                            <option value="{{$responsable->id_personal}}" {{$accionPlan->id_responsable_revisar == $responsable->id_personal ? 'selected' :''}}>
                                                                                {{$responsable->nombre}}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="fecha_implementar">Fecha programada para terminar la actividad</label>
                                                                    <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_implementar_plan[]" value="{{ $accionPlan->fecha_implantar_accion }}">
                                                                </div>
                                                                <div class="tw:mb-4">
                                                                    <label for="fecha_verificacion">
                                                                        Fecha programada de la verificación
                                                                    </label>
                                                                    <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_verificacion_plan[]" value="{{ $accionPlan->fecha_verificacion }}">
                                                                </div>
                                                            </div>
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label>Medio verificación</label>
                                                                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="medio_verificacion_plan[]">
                                                                        @foreach($evidenciaValida as $row)
                                                                            <option value="{{$row->id_evidencia}}" {{ $accionPlan->id_evidencia == $row->id_evidencia ? 'selected' : '' }}>
                                                                                {{$row->descripcion}}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                {{--<div class="tw:mb-4">
                                                                    <label for="evidencia_acciones">Cargar evidencia</label>
                                                                    <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" name="evidencia_acciones[]" id="evidencia_acciones" multiple accept=".pdf">
                                                                </div>--}}
                                                            </div>
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                {{--<a id="add_accion_plan_implementaction" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="#" data-toggle="tooltip" title="Agregar">
                                                                    <span class="fa fa-plus"></span>
                                                                </a>--}}
                                                                <a class="btn-remove-accion-plan tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="#!" data-toggle="tooltip" title="Eliminar">
                                                                    <span class="fa fa-trash"></span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            <div class="tw:mb-4">
                                                                <label for="acciones">Acciones</label>
                                                                <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" name="acciones_plan[]" id="acciones"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            <div class="tw:mb-4">
                                                                <label for="id_personal_implementar">
                                                                    Responsable de la actividad
                                                                </label>
                                                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_implementar_plan[]" id="id_personal_implementar">
                                                                    @foreach($personas as $responsable)
                                                                        <option value="{{$responsable->id_personal}}" {{$responsable->id_personal == $responsable->id_personal ? 'selected' :''}}> {{$responsable->nombre}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <br>
                                                            <div class="tw:mb-4">
                                                                <label for="id_personal_revisar">
                                                                    Responsable de revisar la eficacia de la actividad
                                                                </label>
                                                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_revisar_plan[]" id="id_personal_revisar">
                                                                    @foreach($personas as $responsable)
                                                                        <option value="{{$responsable->id_personal}}" {{$responsable->id_personal == $responsable->id_personal ? 'selected' :''}}> {{$responsable->nombre}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            <div class="tw:mb-4">
                                                                <label for="fecha_implementar">Fecha programada para terminar la actividad</label>
                                                                <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_implementar_plan[]">
                                                            </div>
                                                            <div class="tw:mb-4">
                                                                <label for="fecha_verificacion">
                                                                    Fecha programada de la verificación
                                                                </label>
                                                                <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_verificacion_plan[]">
                                                            </div>
                                                        </div>
                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            <div class="tw:mb-4">
                                                                <label for="medio_verificacion_plan">
                                                                    Medio de verificación
                                                                </label>
                                                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="medio_verificacion_plan[]" id="medio_verificacion_plan[]">
                                                                    <option value="" disabled selected>Seleccionar evidencia</option>
                                                                    @foreach($evidenciaValida as $row)
                                                                        <option value="{{$row->id_evidencia}}">{{$row->descripcion}}</option>
                                                                    @endforeach
                                                                </select>

                                                            </div>
                                                        </div>
                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            {{--<div class="tw:mb-4">
                                                                <label for="evidencia_acciones">Cargar evidencia</label>
                                                                <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" name="evidencia_acciones[]" id="evidencia_acciones" multiple accept=".pdf">
                                                            </div>--}}
                                                        </div>
                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">

                                                            <a class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="" data-toggle="tooltip" title="Eliminar">
                                                                <span class="fa fa-trash"></span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                @endif
                                                <a id="add_accion_plan_implementaction" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="#" data-toggle="tooltip" title="Agregar">
                                                    <span class="fa fa-plus"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="cont_acciones_plan_implementacion"></div>

                                    {{--CONTENEDOR DE CORRECCIONES--}}
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="contenedor_plan_correcciones" style="display:none;">
                                        <div class="tw:w-full tw:lg:w-11/12 tw:mb-4 tw:px-2 tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
                                            <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4 tw:sm:px-6 tw:sm:py-5">
                                                <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">{{$datos->id_clasificacion==1?"Plan de corrección":""}}</h3>
                                            </div>
                                            <div class="tw:p-5 tw:sm:p-6">
                                                @if($accionesCorreccion->count() > 0)
                                                    @foreach($accionesCorreccion as $accionCorreccion)
                                                        <div class="item_correccion tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                            <input type="hidden" name="id_correccion_accion[]" value="{{$accionCorreccion->id_plan_acciones}}">
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="acciones">Acciones</label>
                                                                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" id="acciones" name="acciones_correcciones[]">{{$accionCorreccion->acciones}}</textarea>
                                                                </div>
                                                            </div>

                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="id_responsable_implantar">Responsable de implantar</label>
                                                                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_implementar_correccion[]">
                                                                        @foreach($personas as $responsable)
                                                                            <option value="{{$responsable->id_personal}}" {{ $accionCorreccion->id_responsable_implantar == $responsable->id_personal ? 'selected' : '' }}>
                                                                                {{$responsable->nombre}}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div class="tw:mb-4">
                                                                    <label for="personal_revisar_correccion">Responsable de revisar</label>
                                                                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_revisar_correccion[]">
                                                                        @foreach($personas as $responsable)
                                                                            <option value="{{$responsable->id_personal}}" {{$accionCorreccion->id_responsable_revisar == $responsable->id_personal ? 'selected' :''}}>
                                                                                {{$responsable->nombre}}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="fecha_implementar">Fecha programada para implementar la acción</label>
                                                                    <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_implementar_correccion[]" value="{{ $accionCorreccion->fecha_implantar_accion }}">
                                                                </div>
                                                                <div class="tw:mb-4">
                                                                    <label for="fecha_verificacion">Fecha programada de la verificación</label>
                                                                    <input type="date" name="fecha_verificacion_correccion[]" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" value="{{ $accionCorreccion->fecha_verificacion }}">
                                                                </div>
                                                            </div>


                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label>Medio verificación</label>
                                                                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="medio_verificacion_correccion[]">
                                                                        @foreach($evidenciaValida as $row)
                                                                            <option value="{{$row->id_evidencia}}" {{ $accionCorreccion->id_evidencia == $row->id_evidencia ? 'selected' : '' }}>
                                                                                {{$row->descripcion}}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            {{--<div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="evidencia_correcciones">Cargar evidencia</label>
                                                                    <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" name="evidencia_correcciones[]" id="evidencia_correcciones" multiple accept=".pdf">
                                                                </div>
                                                            </div>--}}

                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                {{--<a class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="#" id="add_accion_plan_correcciones" data-toggle="tooltip" title="Agregar">
                                                                    <span class="fa fa-plus"></span>
                                                                </a>--}}
                                                                <a class="btn-remove-correccion tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="" data-toggle="tooltip" title="Eliminar">
                                                                    <span class="fa fa-trash"></span>
                                                                </a>
                                                            </div>

                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            <div class="tw:mb-4">
                                                                <label for="acciones">Acciones</label>
                                                                <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" id="acciones" name="acciones_correcciones[]"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            <div class="tw:mb-4">
                                                                <label for="id_responsable_implantar">Responsable de implantar</label>
                                                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_implementar_correccion[]">
                                                                    @foreach($personas as $responsable)
                                                                        <option value="{{$responsable->id_personal}}">{{$responsable->nombre}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="tw:mb-4">
                                                                <label for="personal_revisar_correccion">Responsable de revisar</label>
                                                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_revisar_correccion[]">
                                                                    @foreach($personas as $responsable)
                                                                        <option value="{{$responsable->id_personal}}">{{$responsable->nombre}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            <div class="tw:mb-4">
                                                                <label for="fecha_implementar">Fecha programada para implementar la acción</label>
                                                                <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_implementar_correccion[]">
                                                            </div>
                                                            <div class="tw:mb-4">
                                                                <label for="fecha_verificacion">Fecha programada de la verificación</label>
                                                                <input type="date" name="fecha_verificacion_correccion[]" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                                                            </div>
                                                        </div>


                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            <div class="tw:mb-4">
                                                                <label for="fecha_implementar">Medio de verificación</label>
                                                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  name="medio_verificacion_correccion[]" id="medio_verificacion_correccion[]">
                                                                    @foreach($evidenciaValida as $row)
                                                                        <option value="{{$row->id_evidencia}}">{{$row->descripcion}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        {{--<div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                            <div class="tw:mb-4">
                                                                <label for="evidencia_correcciones">Cargar evidencia</label>
                                                                <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" name="evidencia_correcciones[]" id="evidencia_correcciones" multiple accept=".pdf">
                                                            </div>
                                                        </div>--}}

                                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">

                                                            <a class="btn-remove-correccion tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="" data-toggle="tooltip" title="Eliminar">
                                                                <span class="fa fa-trash"></span>
                                                            </a>
                                                        </div>

                                                    </div>
                                                @endif
                                                <a class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="#" id="add_accion_plan_correcciones" data-toggle="tooltip" title="Agregar">
                                                    <span class="fa fa-plus"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    {{--DIV PARA EL CONTENEDOR NUEVO QUE SE AGREGA EN EL BOTÓN AGREGAR--}}
                                    <div id="cont_correcciones_implementadas"></div>



                                    @if($datos->id_clasificacion==2)
                                        <!-- CONTENEDOR PRINCIPAL -->
                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="contenedor_oportunidades" style="display:none;">
                                            <div class="tw:w-full tw:lg:w-11/12 tw:mb-4 tw:px-2 tw:rounded-2xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
                                                <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4 tw:sm:px-6 tw:sm:py-5">
                                                    <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">Plan de implementación</h3>
                                                </div>
                                                <div class="tw:p-5 tw:sm:p-6">
                                                    @if($accionesOportunidad->count() > 0)
                                                        @foreach($accionesOportunidad as $accionOportunidad)
                                                            <div class="item_oportunidad tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                                <input type="hidden" name="id_oportunidad_accion[]" value="{{$accionOportunidad->id_plan_acciones}}">
                                                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                    <div class="tw:mb-4">
                                                                        <label for="acciones">Acciones</label>
                                                                        <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" name="acciones_oportunidades[]">{{$accionOportunidad->acciones}}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                    <div class="tw:mb-4">
                                                                        <label for="id_personal_implementar">Responsable de la actividad</label>
                                                                        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_implementar_oportunidades[]">
                                                                            @foreach($personas as $responsable)
                                                                                <option value="{{$responsable->id_personal}}" {{ $accionOportunidad->id_responsable_implantar == $responsable->id_personal ? 'selected' : '' }}>
                                                                                    {{$responsable->nombre}}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <br>
                                                                    <div class="tw:mb-4">
                                                                        <label for="id_personal_revisar">Responsable de revisar la eficacia de la actividad</label>
                                                                        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_revisar_oportunidades[]">
                                                                            @foreach($personas as $responsable)
                                                                                <option value="{{$responsable->id_personal}}" {{$accionOportunidad->id_responsable_revisar == $responsable->id_personal ? 'selected' :''}}>
                                                                                    {{$responsable->nombre}}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                    <div class="tw:mb-4">
                                                                        <label for="fecha_implementar">Fecha programada para terminar la actividad</label>
                                                                        <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_implementar_oportunidades[]" value="{{ $accionOportunidad->fecha_implantar_accion }}">
                                                                    </div>
                                                                    <div class="tw:mb-4">
                                                                        <label for="fecha_verificacion">Fecha programada de la verificación</label>
                                                                        <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_verificacion_oportunidades[]" value="{{ $accionOportunidad->fecha_verificacion }}">
                                                                    </div>
                                                                </div>
                                                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                    <div class="tw:mb-4">
                                                                        <label for="medio_verificacion">Medio de verificación</label>
                                                                        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="medio_verificacion_oportunidades[]">
                                                                            @foreach($evidenciaValida as $row)
                                                                                <option value="{{$row->id_evidencia}}" {{ $accionOportunidad->id_evidencia == $row->id_evidencia ? 'selected' : '' }}>
                                                                                    {{$row->descripcion}}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                {{--<div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                    <div class="tw:mb-4">
                                                                        <label for="evidencia_oportunidades">Cargar evidencia</label>
                                                                        <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" name="evidencia_oportunidades[]" id="evidencia_oportunidades" multiple accept=".pdf">
                                                                    </div>
                                                                </div>--}}
                                                                <a href="#!" class="btn-remove-oportunidad tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="tooltip" title="Eliminar">
                                                                    <span class="fa fa-trash"></span>
                                                                </a>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="item_oportunidad tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="acciones">Acciones</label>
                                                                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" name="acciones_oportunidades[]"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="id_personal_implementar">Responsable de la actividad</label>
                                                                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_implementar_oportunidades[]">
                                                                        @foreach($personas as $responsable)
                                                                            <option value="{{$responsable->id_personal}}">{{$responsable->nombre}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <br>
                                                                <div class="tw:mb-4">
                                                                    <label for="id_personal_revisar">Responsable de revisar la eficacia de la actividad</label>
                                                                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_revisar_oportunidades[]">
                                                                        @foreach($personas as $responsable)
                                                                            <option value="{{$responsable->id_personal}}">{{$responsable->nombre}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="fecha_implementar">Fecha programada para terminar la actividad</label>
                                                                    <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_implementar_oportunidades[]">
                                                                </div>
                                                                <div class="tw:mb-4">
                                                                    <label for="fecha_verificacion">Fecha programada de la verificación</label>
                                                                    <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="fecha_verificacion_oportunidades[]">
                                                                </div>
                                                            </div>
                                                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="medio_verificacion">Medio de verificación</label>
                                                                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="medio_verificacion_oportunidades[]">
                                                                        @foreach($evidenciaValida as $row)
                                                                            <option value="{{$row->id_evidencia}}">{{$row->descripcion}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            {{--<div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                                <div class="tw:mb-4">
                                                                    <label for="evidencia_oportunidades">Cargar evidencia</label>
                                                                    <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" name="evidencia_oportunidades[]" id="evidencia_oportunidades" multiple accept=".pdf">
                                                                </div>
                                                            </div>--}}
                                                            <a href="#!" class="btn-remove-oportunidad tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="tooltip" title="Eliminar">
                                                                <span class="fa fa-trash"></span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <a href="#!" id="add_accion_plan_oportunidades" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="tooltip" title="Agregar">
                                                            <span class="fa fa-plus"></span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- DIV PARA EL CONTENEDOR NUEVO QUE SE AGREGA -->
                                    <div id="cont_oportunidades_implementadas"></div>

                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:text-sky-800 tw:text-center">
                                            <h4 class="tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Actualización de riesgos y oportunidades</h4>
                                        </div>
                                        <div class="tw:w-full tw:lg:w-full tw:px-2">
                                            <div class="tw:w-full tw:lg:w-full tw:px-2">
                                                <div class="tw:flex tw:items-center tw:gap-2 tw:mr-4 tw:inline-flex">
                                                    @if($asignacion->estado == 7)
                                                        <input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="actulizacion_riesgos" id="actulizacion_riesgos_si" value="1"
                                                                {{ old('actulizacion_riesgos', $asignacion->actualizacion_riesgos) == 1 ? 'checked' : '' }}>
                                                    @else
                                                        <input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="actulizacion_riesgos" id="actulizacion_riesgos_si" value="1">
                                                    @endif
                                                    <label class="tw:text-sm tw:text-gray-700" for="actulizacion_riesgos_si">
                                                        SI ¿Por qué?
                                                    </label>
                                                </div>
                                                <div class="tw:flex tw:items-center tw:gap-2 tw:mr-4 tw:inline-flex">
                                                    @if($asignacion->estado == 7)
                                                        <input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="actulizacion_riesgos" id="actulizacion_riesgos_no" value="0"
                                                                {{ old('actulizacion_riesgos', $asignacion->actualizacion_riesgos) == 0 ? 'checked' : '' }}>
                                                    @else
                                                        <input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="actulizacion_riesgos" id="actulizacion_riesgos_no" value="0">
                                                    @endif
                                                    <label class="tw:text-sm tw:text-gray-700" for="actulizacion_riesgos_no">
                                                        NO ¿Por qué?
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="tw:w-full tw:lg:w-full tw:mt-4 tw:px-2">
                                                @if($asignacion->estado == 7)
                                                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" name="motivo_actualizacion_riesgos" id="motivo_actualizacion_riesgos" rows="6">{{ old('motivo_actualizacion_riesgos', $asignacion->valor_actr) }}</textarea>
                                                @else
                                                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" name="motivo_actualizacion_riesgos" id="motivo_actualizacion_riesgos" rows="6"></textarea>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:mt-6">
                                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:text-sky-800 tw:text-center">
                                            <h4 class="tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Cambios al sistema de gestión para organizaciones educativas</h4>
                                        </div>
                                        <div class="tw:w-full tw:lg:w-full tw:px-2">
                                            <div class="tw:w-full tw:lg:w-full tw:px-2">
                                                <div class="tw:flex tw:items-center tw:gap-2 tw:mr-4 tw:inline-flex">
                                                    @if($asignacion->estado == 7)
                                                        <input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="cambios_sistemaOE" id="cambios_sistemaOE_si" value="1"
                                                                {{ old('cambios_sistemaOE', $asignacion->cambios_sistema) == 1 ? 'checked' : '' }}>
                                                    @else
                                                        <input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="cambios_sistemaOE" id="cambios_sistemaOE_si" value="1">
                                                    @endif
                                                    <label class="tw:text-sm tw:text-gray-700" for="cambios_sistemaOE_si">
                                                        SI ¿Por qué?
                                                    </label>
                                                </div>
                                                <div class="tw:flex tw:items-center tw:gap-2 tw:mr-4 tw:inline-flex">
                                                    @if($asignacion->estado == 7)
                                                        <input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="cambios_sistemaOE" id="cambios_sistemaOE_no" value="0"
                                                                {{ old('cambios_sistemaOE', $asignacion->cambios_sistema) == 0 ? 'checked' : '' }}>
                                                    @else
                                                        <input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="cambios_sistemaOE" id="cambios_sistemaOE_no" value="0">
                                                    @endif
                                                    <label class="tw:text-sm tw:text-gray-700" for="cambios_sistemaOE_no">
                                                        NO ¿Por qué?
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="tw:w-full tw:lg:w-full tw:mt-4 tw:px-2">
                                                @if($asignacion->estado == 7)
                                                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" name="motivo_cambios_sistemaOE" id="motivo_cambios_sistemaOE" rows="6">{{ old('motivo_cambios_sistemaOE', $asignacion->valor_cambios) }}</textarea>
                                                @else
                                                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" name="motivo_cambios_sistemaOE" id="motivo_cambios_sistemaOE" rows="6"></textarea>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Botón Guardar Centrado -->
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:mt-6">
                                        <div class="tw:w-full tw:lg:w-full tw:text-center tw:px-2">
                                            <button type="submit" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:disabled:bg-green-300 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base">
                                                <i class="fa fa-floppy-o tw:mr-2"></i>Enviar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            @endforeach

        </form>
    </main>

    {{--CONTENEDOR FAKE DEL PLAN DE ACCIONES CORRECTIVAS--}}
    <div id="cont_acciones_plan_implementacion_fake" style="display: none">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" class="item_acciones_plan_implementacion">
            <input type="hidden" name="id_plan_accion[]" value="">
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="acciones">Acciones</label>
                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" id="acciones_plan" name="acciones_plan[]"></textarea>
                </div>
            </div>
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="id_personal_implementar">
                        Responsable de la actividad
                    </label>
                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  name="personal_implementar_plan[]">
                        @foreach($personas as $responsable)
                            <option value="{{$responsable->id_personal}}" {{$responsable->id_personal == $responsable->id_personal ? 'selected' :''}}> {{$responsable->nombre}}</option>

                        @endforeach
                    </select>
                </div>
                <br>
                <div class="tw:mb-4">
                    <label for="id_personal_revisar">
                        Responsable de revisar la eficacia de la actividad
                    </label>
                    <select  class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_revisar_plan[]">
                        @foreach($personas as $responsable)
                            <option value="{{$responsable->id_personal}}" {{$responsable->id_personal == $responsable->id_personal ? 'selected' :''}}> {{$responsable->nombre}}</option>
                        @endforeach
                    </select>
                </div>

            </div>
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="fecha_implementar">Fecha programada para terminar la actividad</label>
                    <input type="date" name="fecha_implementar_plan[]" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                </div>
                <div class="tw:mb-4">
                    <label for="fecha_implementar">
                        Fecha programada de la verificación
                    </label>
                    <input type="date" name="fecha_verificacion_plan[]" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                </div>

            </div>
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="fecha_implementar">
                        Medio de verificación
                    </label>
                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  name="medio_verificacion_plan[]" id="">
                        @foreach($evidenciaValida as $row)
                            <option value="{{$row->id_evidencia}}">{{$row->descripcion}}</option>
                        @endforeach
                    </select>
                </div>



            </div>
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                {{--<div class="tw:mb-4">
                    <label for="evidencia_acciones">Cargar evidencia</label>
                    <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" name="evidencia_acciones[]" id="evidencia_acciones" multiple accept=".pdf">
                </div>--}}
                <a href="#!" id="" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="tooltip" title="Eliminar"><span class="fa fa-trash"></span>
                </a>
            </div>
        </div>

    </div>

    {{--CONTENEDOR FAKE DEL PROGRAMA DE CORRECCIONES--}}
    <div id="contenedor_plan_correcciones_fake" style="display: none">
        <div class="item_correccion tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <input type="hidden" name="id_correccion_accion[]" value="">
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="acciones">Acciones</label>
                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" name="acciones_correcciones[]"></textarea>
                </div>
            </div>
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="id_responsable_implantar">Responsable de implantar</label>
                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_implementar_correccion[]">
                        @foreach($personas as $responsable)
                            <option value="{{$responsable->id_personal}}">{{$responsable->nombre}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tw:mb-4">
                    <label for="personal_revisar_correccion">Responsable de revisar</label>
                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_revisar_correccion[]">
                        @foreach($personas as $responsable)
                            <option value="{{$responsable->id_personal}}">{{$responsable->nombre}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="fecha_implementar">Fecha programada para implementar la acción</label>
                    <input type="date" name="fecha_implementar_correccion[]" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                </div>
                <div class="tw:mb-4">
                    <label for="fecha_verificacion">Fecha programada de la verificación</label>
                    <input type="date" name="fecha_verificacion_correccion[]" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                </div>
            </div>

            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="medio_verificacion_correccion">Medio de verificación</label>
                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="medio_verificacion_correccion[]">
                        @foreach($evidenciaValida as $row)
                            <option value="{{$row->id_evidencia}}">{{$row->descripcion}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            {{--<div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="evidencia_correcciones">Cargar evidencia</label>
                    <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" name="evidencia_correcciones[]" id="evidencia_correcciones" multiple accept=".pdf">
                </div>
            </div>--}}

            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <a href="#!" class="btn-remove-correccion tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="tooltip" title="Eliminar">
                    <span class="fa fa-trash"></span>
                </a>
            </div>
        </div>
    </div>

    <!-- CONTENEDOR FAKE DEL PLAN DE IMPLEMENTACIÓN (OPORTUNIDADES) -->
    <div id="contenedor_oportunidades_fake" style="display:none;">
        <div class="item_oportunidad tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <input type="hidden" name="id_oportunidad_accion[]" value="">
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="acciones">Acciones</label>
                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="5" name="acciones_oportunidades[]"></textarea>
                </div>
            </div>
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="id_personal_implementar">Responsable de la actividad</label>
                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_implementar_oportunidades[]">
                        @foreach($personas as $responsable)
                            <option value="{{$responsable->id_personal}}">{{$responsable->nombre}}</option>
                        @endforeach
                    </select>
                </div>
                <br>
                <div class="tw:mb-4">
                    <label for="id_personal_revisar">Responsable de revisar la eficacia de la actividad</label>
                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="personal_revisar_oportunidades[]">
                        @foreach($personas as $responsable)
                            <option value="{{$responsable->id_personal}}">{{$responsable->nombre}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="fecha_implementar">Fecha programada para terminar la actividad</label>
                    <input type="date" name="fecha_implementar_oportunidades[]" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                </div>
                <div class="tw:mb-4">
                    <label for="fecha_verificacion">Fecha programada de la verificación</label>
                    <input type="date" name="fecha_verificacion_oportunidades[]" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11">
                </div>
            </div>
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                <div class="tw:mb-4">
                    <label for="medio_verificacion">Medio de verificación</label>
                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="medio_verificacion_oportunidades[]">
                        @foreach($evidenciaValida as $row)
                            <option value="{{$row->id_evidencia}}">{{$row->descripcion}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                {{--<div class="tw:mb-4">
                    <label for="evidencia_oportunidades">Cargar evidencia</label>
                    <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" name="evidencia_oportunidades[]" id="evidencia_oportunidades" multiple accept=".pdf">
                </div>--}}
                <a href="#!" class="btn-remove-oportunidad tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="tooltip" title="Eliminar">
                    <span class="fa fa-trash"></span>
                </a>
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function () {
            $( "#save_accion" ).on( "submit", function( event ) {
                let isValid=true;

                let ra_act_riesgo=$('input[name="actulizacion_riesgos"]:checked').val()
                let ra_camb=$('input[name="cambios_sistemaOE"]:checked').val()

                if (
                    $("#analisis").val() == "" ||
                    ra_act_riesgo === undefined ||
                    ra_camb === undefined ||
                    $("#motivo_actualizacion_riesgos").val() == "" ||
                    $("#motivo_cambios_sistemaOE").val() == "" ||
                    ($("#contenedor_plan_acciones").is(":visible") && $("#acciones").val() == "") ||
                    ($("#cont_valid_accion_correctiva").is(":visible") && $("#accion_correctiva").val() == "") ||
                    ($("#cont_valid_reuiere_accion").is(":visible") && $('textarea[name="causa_raiz"]').val() == "") ||

                        @if($datos->id_clasificacion == 1)
                        $('input[name="requiere_accion"]:checked').length === 0 ||
                    $('input[name="requiere_correccion"]:checked').length === 0 ||
                        @endif

                            false // <- evita que el último "||" cause error
                )
                    isValid = false;

                if ($("#contenedor_plan_correcciones").is(":visible")) {
                    $("#contenedor_plan_correcciones textarea[name='acciones_correcciones[]'], #cont_correcciones_implementadas textarea[name='acciones_correcciones[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_correcciones input[name='fecha_implementar_correccion[]'], #cont_correcciones_implementadas input[name='fecha_implementar_correccion[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_correcciones input[name='fecha_verificacion_correccion[]'], #cont_correcciones_implementadas input[name='fecha_verificacion_correccion[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_correcciones select[name='medio_verificacion_correccion[]'], #cont_correcciones_implementadas select[name='medio_verificacion_correccion[]']").each(function () {
                        if ($(this).val() === "" || $(this).val() === null) {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_correcciones select[name='personal_implementar_correccion[]'], #cont_correcciones_implementadas select[name='personal_implementar_correccion[]']").each(function () {
                        if ($(this).val() === "" || $(this).val() === null) {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_correcciones select[name='personal_revisar_correccion[]'], #cont_correcciones_implementadas select[name='personal_revisar_correccion[]']").each(function () {
                        if ($(this).val() === "" || $(this).val() === null) {
                            isValid = false;
                        }
                    });
                }

                if ($("#contenedor_plan_acciones").is(":visible")) {
                    $("#contenedor_plan_acciones textarea[name='acciones_plan[]'], #cont_acciones_plan_implementacion textarea[name='acciones_plan[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_acciones select[name='personal_implementar_plan[]'], #cont_acciones_plan_implementacion select[name='personal_implementar_plan[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_acciones select[name='personal_revisar_plan[]'], #cont_acciones_plan_implementacion select[name='personal_revisar_plan[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_acciones input[name='fecha_implementar_plan[]'], #cont_acciones_plan_implementacion input[name='fecha_implementar_plan[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_acciones input[name='fecha_verificacion_plan[]'], #cont_acciones_plan_implementacion input[name='fecha_verificacion_plan[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_plan_acciones select[name='medio_verificacion_plan[]'], #cont_acciones_plan_implementacion select[name='medio_verificacion_plan[]']").each(function () {
                        if ($(this).val() === "" || $(this).val() === null) {
                            isValid = false;
                        }
                    });
                }

                if ($("#contenedor_oportunidades").is(":visible")) {
                    $("#contenedor_oportunidades textarea[name='acciones_oportunidades[]'], #cont_oportunidades_implementadas textarea[name='acciones_oportunidades[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_oportunidades select[name='personal_implementar_oportunidades[]'], #cont_oportunidades_implementadas select[name='personal_implementar_oportunidades[]']").each(function () {
                        if ($(this).val() === "" || $(this).val() === null) {
                            isValid = false;
                        }
                    });

                    $("#contenedor_oportunidades select[name='personal_revisar_oportunidades[]'], #cont_oportunidades_implementadas select[name='personal_revisar_oportunidades[]']").each(function () {
                        if ($(this).val() === "" || $(this).val() === null) {
                            isValid = false;
                        }
                    });

                    $("#contenedor_oportunidades input[name='fecha_implementar_oportunidades[]'], #cont_oportunidades_implementadas input[name='fecha_implementar_oportunidades[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_oportunidades input[name='fecha_verificacion_oportunidades[]'], #cont_oportunidades_implementadas input[name='fecha_verificacion_oportunidades[]']").each(function () {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                        }
                    });

                    $("#contenedor_oportunidades select[name='medio_verificacion_oportunidades[]'], #cont_oportunidades_implementadas select[name='medio_verificacion_oportunidades[]']").each(function () {
                        if ($(this).val() === "" || $(this).val() === null) {
                            isValid = false;
                        }
                    });
                }

                @if($datos->id_clasificacion==2)

                $("#contenedor_oportunidades textarea[name*='acciones_oportunidades']").each(function()
                {
                    if($(this).val()=="")
                        isValid=false
                })
                $("#contenedor_oportunidades select[name*='personal_implementar_plan']").each(function()
                {
                    if($(this).val()=="")
                        isValid=false
                })
                $("#contenedor_oportunidades select[name*='personal_revisar_plan']").each(function()
                {
                    if($(this).val()=="")
                        isValid=false
                })
                $("#contenedor_oportunidades input[name*='fecha_implementar_plan']").each(function()
                {
                    if($(this).val()=="")
                        isValid=false
                })
                $("#contenedor_oportunidades input[name*='fecha_verificacion_plan']").each(function()
                {
                    if($(this).val()=="")
                        isValid=false
                })
                $("#contenedor_oportunidades select[name*='medio_verificacion_plan']").each(function()
                {
                    if($(this).val()=="")
                        isValid=false
                })

                @else


                @endif

                @if($datos->id_clasificacion == 1)
                const accionVal = $('input[name="requiere_accion"]:checked').val();
                const correccionVal = $('input[name="requiere_correccion"]:checked').val();

                if (accionVal === "0" && correccionVal === "0") {
                    isValid = false;

                    swal({
                        title: "No puedes seleccionar 'NO' en ambas opciones",
                        text: "Debe marcar 'SI' al menos en 'Actividad Correctiva' o en 'Corrección'.",
                        icon: "warning",
                        confirmButtonText: "Aceptar"
                    });

                    return false; // Detener envío del formulario
                }
                @endif

                if(!isValid) {
                    event.preventDefault();
                    swal({
                        title: "Llenar todos los campos",
                        allowOutsideClick: false,
                        // showCancelButton: true,
                        //  cancelButtonText: 'Cancelar',
                        confirmButtonText: 'Aceptar',
                    })
                }
            });

            $("#cont_acciones_plan_implementacion").on("click", "a",function(){
                $(this).parent().parent().html("");
            });

            $("#add_accion_plan_implementaction").click(function(){
                $("#cont_acciones_plan_implementacion").append($("#cont_acciones_plan_implementacion_fake").html());
            });
            $(".requiere_accion_correctiva").click(function (){
                let value=$(this).val();
                if(value==1)
                {
                    $("#contenedor_plan_acciones").show();
                    // $("#contenedor_plan_correcciones").hide();

                    $("#cont_valid_accion_correctiva").show();
                    //$("#cont_valid_reuiere_accion").hide();

                    //$("#requiere_correccion_si").prop('checked', false);
                    //$("#requiere_correccion_no").prop('checked', true);;

                }
                else
                {
                    $("#contenedor_plan_acciones").hide();
                    //$("#contenedor_plan_correcciones").show();

                    // $("#requiere_correccion_no").prop('checked', false);
                    //  $("#requiere_correccion_si").prop('checked', true);

                    $("#cont_valid_accion_correctiva").hide();
                    //$("#cont_valid_reuiere_accion").show();

                }

            });

            $(".requiere_correccion").click(function (){
                let value=$(this).val();
                if(value==1) {
                    //$("#requiere_accion_correctiva_si").prop('checked', false);
                    //$("#requiere_accion_correctiva_no").prop('checked', true);;

                    $("#cont_valid_reuiere_accion").show();
                    //$("#cont_valid_accion_correctiva").hide();

                    // $("#contenedor_plan_acciones").hide();
                    $("#contenedor_plan_correcciones").show();

                }
                else
                {
                    //$("#contenedor_plan_acciones").show();
                    $("#contenedor_plan_correcciones").hide();

                    // $("#requiere_accion_correctiva_si").prop('checked', true);
                    //$("#requiere_accion_correctiva_no").prop('checked', false);

                    $("#cont_valid_reuiere_accion").hide();
                    //$("#cont_valid_accion_correctiva").show();

                }
            });

            $("#active_viable").click(function(){
                // TNotify.alert("ok");
                let isViable=$(this).is(':checked');
                if(isViable) {
                    $("#contenedor_oportunidades").show()

                }
                else {
                    $("#contenedor_oportunidades").hide()

                }

            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.body.addEventListener('click', function (e) {
                // Para plan de acciones correcctivas
                if (e.target.closest('#add_accion_plan_implementaction')) {
                    e.preventDefault();
                    let template = document.querySelector('#contenedor_plan_acciones_fake');
                    let clone = template.cloneNode(true);
                    clone.id = '';
                    clone.style.display = 'block';
                    document.querySelector('#cont_acciones_plan_implementacion').appendChild(clone);
                }

                // Para programa de correcciones
                if (e.target.closest('#add_accion_plan_correcciones')) {
                    e.preventDefault();
                    let template = document.querySelector('#contenedor_plan_correcciones_fake');
                    let clone = template.cloneNode(true);
                    clone.id = '';
                    clone.style.display = 'block';
                    document.querySelector('#cont_correcciones_implementadas').appendChild(clone);
                }

                // Eliminar Acción Correctiva (Tipo 1)
                if (e.target.closest('.btn-remove-accion-plan')) {
                    e.preventDefault();
                    // Busca el contenedor padre más cercano con la clase específica
                    e.target.closest('.item_accion_plan')?.remove();
                }

                // Eliminar acción (genérico)
                if (e.target.closest('.btn-remove-correccion')) {
                    e.preventDefault();
                    e.target.closest('.item_correccion')?.remove();
                }

                // Para plan de implementación (oportunidades)
                if (e.target.closest('#add_accion_plan_oportunidades')) {
                    e.preventDefault();
                    let template = document.querySelector('#contenedor_oportunidades_fake');
                    let clone = template.cloneNode(true);
                    clone.id = '';
                    clone.style.display = 'block';
                    document.querySelector('#cont_oportunidades_implementadas').appendChild(clone);
                }

                // Eliminar oportunidad
                if (e.target.closest('.btn-remove-oportunidad')) {
                    e.preventDefault();
                    e.target.closest('.item_oportunidad')?.remove();
                }
            });
        });
    </script>


@endsection