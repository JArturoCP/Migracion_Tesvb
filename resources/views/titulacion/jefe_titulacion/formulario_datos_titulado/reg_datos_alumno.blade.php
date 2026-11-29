@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app', ['datepicker' => true])
@push('styles')
    @vite('resources/css/marco.css')
@endpush
@section('content')
<div class="tw-pantalla">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
            <p>
                <span class="fa fa-arrow-right"></span>
                <a href="{{url("/titulacion/alumnos_registrar_datos_dep/$registro_datos->id_carrera")}}">Estudiantes para registar datos</a>
                <span class="fa fa-chevron-right"></span>
                <span>Registrar datos del estudiante titulado</span>

            </p>
            <br>
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
            <x-panel.encabezado titulo="Registrar datos del estudiante titulado" :migas="['Titulación' => null]" />
        </div>
    </div>

    @if($estado_reg_datos == 0)

    <div data-stepper-secciones  class="tw:space-y-5" data-stepper-errores="{{ json_encode($errors->messages()) }}">
        <x-panel.stepper id="titulacion" :pasos="['Identificación', 'Antecedentes escolares', 'Datos de titulación']" externo />
        <form data-stepper-formulario id="form_guardar_datos_alumno" class="" action="{{url("/titulacion/registrar_formulario_datos/dato_alumno/$id_alumno")}}" role="form" method="POST" >
            {{ csrf_field() }}

    <section id="titulacion-paso-0" data-stepper-seccion  class="tw:space-y-4 tw:motion-safe:animate-in tw:motion-safe:fade-in tw:motion-safe:duration-200">
        <h4 data-stepper-titulo tabindex="-1" class="tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Identificación</h4>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4">
                        <label for="numero_cuenta">Número de cuenta</label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="cuenta" name="cuenta"  readonly value="{{ $registro_datos->no_cuenta }}" />
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="clave_carrera">Clave de  la carrera</label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_clave_carrera" name="id_clave_carrera"  type="hidden"  value="{{ $clave_carrera->id_clave_carrera }}"  required />
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="clave_carrera" name="clave_carrera" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly value="{{ $clave_carrera->clave }}"  required />
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="nombre_carrera">Nombre de la carrera</label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="nombre_carrera" name="nombre_carrera"  readonly value="{{ $registro_datos->carrera }}" />
                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4">
                        <label for="nombre_estudiante">Nombre del estudiante </label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="nombre_estudiante" name="nombre_estudiante"  readonly value="{{ $registro_datos->nombre_al }}" />
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="apaterno_estudiante">Apellido paterno del estudiante </label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="apaterno_estudiante" name="apaterno_estudiante"  readonly value="{{ $registro_datos->apaterno }}" />
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="amaterno_estudiante">Apellido materno del estudiante </label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="amaterno_estudiante" name="amaterno_estudiante"  readonly value="{{ $registro_datos->amaterno }}" />
                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4">
                        <label for="entidad_federativa_estudiante">Entidad federativa donde vive el estudiante </label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="entidad_federativa_estudiante" name="entidad_federativa_estudiante"  readonly value="ESTADO DE {{ $registro_datos->nombre_estado }}" />
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="dropdown">
                        <label for="id_nacionalidad">Nacionalidad del estudiante</label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_nacionalidad" name="id_nacionalidad" data-stepper-requerido="Verifica la nacionalidad del estudiante."  type="hidden"  value="{{ $registro_datos->id_nacionalidad }}"  required />
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="nacionalidad" name="nacionalidad" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly value="{{ $registro_datos->nacionalidad }}"  required />

                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="clave_carrera">Genero</label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_genero" name="id_genero"  type="hidden"  value="{{ $genero->id_genero }}"  required />
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="genero" name="genero" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly value="{{ $genero->genero }}"  required />
                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="dropdown">
                        <label for="id_genero">Sexo</label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_sexo" name="id_sexo"  type="hidden"  value="{{ $sexo->id_sexo }}"  required />
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="sexo" name="sexo" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly value="{{ $sexo->sexo }}"  required />

                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="curp">CURP </label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="curp" name="curp"  readonly value="{{ $registro_datos->curp_al }}" />
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="edad">Edad </label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="edad" name="edad" readonly value="{{ $edad }}" />
                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4">
                        <label for="fecha_nacimiento">Fecha de nacimiento </label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_nacimiento" name="fecha_nacimiento" readonly value="{{ $fecha_nacimiento }}" />
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="tipo_estudiante">¿ Es estudiante?</label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="tipo_estudiante" name="tipo_estudiante"  readonly value="{{ $registro_datos->tipo_estudiante }}" />
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="id_opcion_titulacion">Opción de titulación</label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_opcion_titulacion" name="id_opcion_titulacion"  readonly value="{{ $registro_datos->opcion_titulacion }}" />
                    </div>
                </div>
            </div>
    </section>
    <section id="titulacion-paso-1" data-stepper-seccion  class="tw:space-y-4 tw:motion-safe:animate-in tw:motion-safe:fade-in tw:motion-safe:duration-200">
        <h4 data-stepper-titulo tabindex="-1" class="tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Antecedentes escolares</h4>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-9/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="dropdown">
                        <label for="id_preparatoria">Preparatoria</label>
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_preparatoria" name="id_preparatoria" data-stepper-requerido="Verifica el registro de la preparatoria."  type="hidden"  value="{{ $descuentos_alumn->id_preparatoria }}"  required />
                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="preparatoria" name="preparatoria" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly value="{{ $descuentos_alumn->preparatoria }} ( Entidad federativa: {{ $descuentos_alumn->nom_entidad }} )"  required />

                    </div>

                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4">
                        <?php  $fecha_ingreso_preparatoria=date("d-m-Y",strtotime($registro_datos->fecha_ingreso_preparatoria)) ?>
                        <label for="id_preparatoria">Fecha de ingreso a la preparatoria</label>
                        <input class="datepicker fecha_inicio_prep tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="fecha_inicio_preparatoria" name="fecha_inicio_preparatoria" data-stepper-requerido="Ingresa la fecha de ingreso a la preparatoria." data-date-format="dd/mm/yyyy" placeholder="DD/MM/YYYY" readonly value="{{ $fecha_ingreso_preparatoria }}" required>
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <?php  $fecha_egreso_preparatoria=date("d-m-Y",strtotime($registro_datos->fecha_egreso_preparatoria)) ?>

                        <label for="id_preparatoria">Fecha de egreso a la preparatoria</label>
                        <input class="datepicker fecha_final_prep tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="fecha_final_preparatoria" name="fecha_final_preparatoria" data-stepper-requerido="Ingresa la fecha de egreso de la preparatoria." data-date-format="dd/mm/yyyy" placeholder="DD/MM/YYYY" readonly value="{{ $fecha_egreso_preparatoria }}" required >
                    </div>
                </div>

            </div>
    </section>
    <section id="titulacion-paso-2" data-stepper-seccion  class="tw:space-y-4 tw:motion-safe:animate-in tw:motion-safe:fade-in tw:motion-safe:duration-200">
        <h4 data-stepper-titulo tabindex="-1" class="tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Datos de titulación</h4>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="dropdown">
                        <label for="id_numero_titulacion">Seleccionar folio de titulación</label>
                        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_numero_titulacion" name="id_numero_titulacion" data-stepper-requerido="Selecciona el folio de titulación." required>
                            <option disabled selected hidden>Selecciona una opción</option>
                            @foreach($titulos_disponibles as $titulo)
                                <option value="{{$titulo->id_numero_titulo}}"> {{$titulo->abreviatura_folio_titulo}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="numero_foja_titulo">Número de la foja del título</label>
                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="numero_foja_titulo" name="numero_foja_titulo" data-stepper-requerido="Ingresa el número de foja del título." type="number"  value="{{ $datos_alumnos->numero_foja_titulo }}" required />
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="numero_libro_titulo">Número del libro del título</label>
                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="numero_libro_titulo" name="numero_libro_titulo" data-stepper-requerido="Ingresa el número de libro del título."   type="number"  value="{{ $datos_alumnos->numero_libro_titulo }}"  required/>
                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4">
                        <label for="hora_titulacion">Hora de titulación</label>
                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="hora_titulacion" name="hora_titulacion"  readonly type="text" value="{{ $reg_fecha_titulacion->hora }}"  required/>
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <label for="fecha_titulacion">Fecha de titulación</label>
                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_titulacion" name="fecha_titulacion" readonly type="text" value="{{ $reg_fecha_titulacion->fecha_titulacion }}"  required/>
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">

                        <label for="id_tipo_titulo">Titulo obtenido</label>
                        <div class="tw:mb-4">
                            <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_tipo_titulo" name="id_tipo_titulo"  type="hidden"  value="{{ $titulo_obtenido->id_tipo_titulo }}"  required />
                            <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="tipo_titulo" name="tipo_titulo" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly value="{{ $titulo_obtenido->tipo_titulo }}"  required />

                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="dropdown">
                        <label for="id_decision">Decisión del jurado</label>
                        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_decision" name="id_decision" data-stepper-requerido="Selecciona la decisión del jurado." required>
                            <option disabled selected hidden>Selecciona una opción</option>
                            @foreach($tipos_decisiones as $tipos_decisiones)
                                <option value="{{$tipos_decisiones->id_decision}}"> {{$tipos_decisiones->decision}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <?php  $fecha_ingreso_tesvb=date("d-m-Y",strtotime($registro_datos->fecha_ingreso_tesvb)) ?>

                        <label for="fecha_ingreso_tesvb">Fecha de ingreso al TESVB</label>
                        <input class="datepicker fecha_ingreso_tec tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="fecha_ingreso_tesvb" name="fecha_ingreso_tesvb" data-stepper-requerido="Ingresa la fecha de ingreso al TESVB." data-date-format="dd/mm/yyyy" placeholder="DD/MM/YYYY" value="{{ $fecha_ingreso_tesvb }}" readonly required>
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="tw:mb-4">
                        <?php  $fecha_egreso_tesvb=date("d-m-Y",strtotime($registro_datos->fecha_egreso_tesvb)) ?>

                        <label for="fecha_ingreso_tesvb">Fecha de egreso aL TESVB</label>
                        <input class="datepicker fecha_egreso_tec tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="fecha_egreso_tesvb" name="fecha_egreso_tesvb" data-stepper-requerido="Ingresa la fecha de egreso del TESVB." data-date-format="dd/mm/yyyy" placeholder="DD/MM/YYYY"  value="{{ $fecha_egreso_tesvb }}" readonly required >
                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="dropdown">
                        <label for="id_fundamento_legal">Selecciona fundamento legal del servicio social</label>
                        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_fundamento_legal" name="id_fundamento_legal" data-stepper-requerido="Selecciona el fundamento legal." required>
                            <option disabled selected hidden>Selecciona una opción</option>
                            @foreach($fundamentos_legal_s_s as $fundamento)
                                <option value="{{$fundamento->id_fundamento_legal}}"> {{$fundamento->fundamento_legal}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                    <div class="dropdown">
                        <label for="id_autorizacion_reconocimiento">Selecciona autorización de reconocimiento</label>
                        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_autorizacion_reconocimiento" name="id_autorizacion_reconocimiento" data-stepper-requerido="Selecciona la autorización de reconocimiento." required >
                            <option disabled selected hidden>Selecciona una opción</option>
                            @foreach($autorizaciones_reconocimiento as $autorizacion)
                                <option value="{{$autorizacion->id_autorizacion_reconocimiento}}"> {{$autorizacion->autorizacion_reconocimiento}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

    </section>
        </form>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

            <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[41.6667%] tw:px-2">
                <p></p>
                <button type="submit" form="form_guardar_datos_alumno" id="guardar_datos" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base"  >Guardar datos</button>
                <p><br></p>
            </div>
        </div>

        <x-panel.stepper-navegacion />
    </div>
    @elseif($estado_reg_datos == 1)
            @if($estado_folio_titulo == 0)
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">El estudiante no cuenta con folio de titulo.

                               <p> Para registrar un folio de titulo al estudiante seguir los siguientes pasos:</p>
                                <p>- Dar clic en el modulo catalogo de titulacion</p>
                                <p>- Elegir la opción de registrar tomos de titulos </p>
                                <p>- Seleccionar el tomo activado</p>
                                <p>- Dar clic en la opcion ver titulos</p>
                                <p>- Seleccionar un folio de titulo para el estudiante</p>
                            </div>

                        </div>
                    </div>
                </div>
            @else
    <div data-stepper-secciones data-stepper-inicio="2" class="tw:space-y-5" data-stepper-errores="{{ json_encode($errors->messages()) }}">
        <x-panel.stepper id="titulacion" :pasos="['Identificación', 'Antecedentes escolares', 'Datos de titulación']" externo />
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">


                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:p-5 tw:sm:p-6">

    <section id="titulacion-paso-0" data-stepper-seccion data-stepper-guardado class="tw:space-y-4 tw:motion-safe:animate-in tw:motion-safe:fade-in tw:motion-safe:duration-200">
        <h4 data-stepper-titulo tabindex="-1" class="tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Identificación</h4>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <label for="numero_cuenta" style="color: #1f6fb2">Número de cuenta</label>
                                <h4>{{ $registro_datos->no_cuenta }}</h4>

                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="clave_carrera" style="color: #1f6fb2">Clave de  la carrera</label>
                                    <h4>{{ $datos_alumnos->clave }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="nombre_carrera" style="color: #1f6fb2">Nombre de la carrera</label>
                                    <h4>{{ $registro_datos->carrera }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="nombre_estudiante" style="color: #1f6fb2">Nombre del estudiante </label>
                                    <h4> {{ $registro_datos->nombre_al }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="apaterno_estudiante" style="color: #1f6fb2">Apellido paterno del estudiante </label>
                                    <h4>{{ $registro_datos->apaterno }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="amaterno_estudiante" style="color: #1f6fb2">Apellido materno del estudiante </label>
                                    <h4>{{ $registro_datos->amaterno }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="entidad_federativa_estudiante" style="color: #1f6fb2">Entidad federativa donde vive el estudiante </label>
                                    <h4> ESTADO DE {{ $registro_datos->nombre_estado }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="dropdown">
                                    <label for="id_nacionalidad" style="color: #1f6fb2">Nacionalidad del estudiante</label>
                                    <h4> {{ $datos_alumnos->nacionalidad }}</h4>

                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="dropdown">
                                    <label for="id_genero" style="color: #1f6fb2">Genero</label>
                                    <h4> {{ $datos_alumnos->genero }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="dropdown">
                                    <label for="id_genero" style="color: #1f6fb2">Sexo</label>
                                    <h4> {{ $datos_alumnos->sexo }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="curp" style="color: #1f6fb2">CURP </label>
                                    <h4>{{ $registro_datos->curp_al }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="edad" style="color: #1f6fb2">Edad </label>
                                    <h4>{{ $edad }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="fecha_nacimiento" style="color: #1f6fb2">Fecha de nacimiento </label>
                                    <h4>{{ $fecha_nacimiento }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="tipo_estudiante" style="color: #1f6fb2">¿ Es estudiante?</label>
                                    <h4>{{ $registro_datos->tipo_estudiante }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="id_opcion_titulacion" style="color: #1f6fb2">Opción de titulación</label>
                                    <h4>{{ $registro_datos->opcion_titulacion }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-10/12 tw:px-2">
                                <div class="dropdown">
                                    <label for="id_preparatoria" style="color: #1f6fb2">Preparatoria</label>
                                    <h4>Nombre de la preparatoria: {{ $datos_alumnos->preparatoria }} Entidad Federativa: {{ $datos_alumnos->nom_entidad }}</h4>
                                </div>

                            </div>
                        </div>
    </section>
    <section id="titulacion-paso-1" data-stepper-seccion data-stepper-guardado class="tw:space-y-4 tw:motion-safe:animate-in tw:motion-safe:fade-in tw:motion-safe:duration-200">
        <h4 data-stepper-titulo tabindex="-1" class="tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Antecedentes escolares</h4>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="id_preparatoria" style="color: #1f6fb2">Fecha de ingreso a la preparatoria</label>
                                    <h4> {{ $datos_alumnos->fecha_ingreso_preparatoria }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="id_preparatoria" style="color: #1f6fb2">Fecha de egreso a la preparatoria</label>
                                    <h4> {{ $datos_alumnos->fecha_egreso_preparatoria }}</h4>
                                </div>
                            </div>
                        </div>
    </section>
    <section id="titulacion-paso-2" data-stepper-seccion @if($oficio_recursos && $acta_titulacion?->id_autorizar && ($estado_mencion_honorifica != 1 || $datos_mencion_honorifica)) data-stepper-guardado @endif class="tw:space-y-4 tw:motion-safe:animate-in tw:motion-safe:fade-in tw:motion-safe:duration-200">
        <h4 data-stepper-titulo tabindex="-1" class="tw:text-sm tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Datos de titulación</h4>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="folio_titulo" style="color: #1f6fb2">Folio del titulo</label>
                                    <h4> {{ $datos_alumnos->abreviatura_folio_titulo }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="numero_foja_titulo" style="color: #1f6fb2">Número de la foja del título</label>
                                    <h4> {{ $datos_alumnos->numero_foja_titulo }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="numero_libro_titulo" style="color: #1f6fb2">Número del libro del título</label>
                                    <h4> {{ $datos_alumnos->numero_libro_titulo }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="hora_titulacion" style="color: #1f6fb2">Hora de titulación</label>
                                    <h4>{{ $reg_fecha_titulacion->hora }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="fecha_titulacion" style="color: #1f6fb2">Fecha de titulación</label>
                                    <h4>{{ $reg_fecha_titulacion->fecha_titulacion }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="dropdown">
                                    <label for="id_tipo_titulo"style="color: #1f6fb2">Titulo obtenido</label>
                                    <h4> {{ $datos_alumnos->tipo_titulo }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="dropdown">
                                    <label for="id_decision" style="color: #1f6fb2">Decisión del jurado</label>
                                    <h4> {{ $datos_alumnos->decision }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="fecha_ingreso_tesvb"style="color: #1f6fb2">Fecha de ingreso al TESVB</label>
                                    <h4> {{ $datos_alumnos->fecha_ingreso_tesvb }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="fecha_ingreso_tesvb" style="color: #1f6fb2">Fecha de egreso aL TESVB</label>
                                    <h4> {{ $datos_alumnos->fecha_egreso_tesvb }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="fecha_ingreso_tesvb" style="color: #1f6fb2">Fundamento legal del servicio social</label>
                                    <h4> {{ $datos_alumnos->fundamento_legal }}</h4>
                                </div>
                            </div>
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="fecha_ingreso_tesvb" style="color: #1f6fb2">Autorización de reconocimiento</label>
                                    <h4> {{ $datos_alumnos->autorizacion_reconocimiento }}</h4>
                                </div>
                            </div>
    </section>

                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[33.3333%] tw:px-2">
                                <p></p>
                                <p></p>
                                <a class="btn_edit_info tw:float-right" href="#" ><span
                                            style="font-size:30px;"
                                            aria-hidden="true"
                                            class="fa fa-cog"
                                            data-toggle="tooltip"
                                            title="Editar datos del estudiante " id="editar_datos_alumnos"></span></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>


    <section data-stepper-detalle="2" class="tw:space-y-4" aria-label="Documentos de titulación">
        <span class="tw:inline-flex tw:rounded-full tw:bg-gray-100 tw:dark:bg-gray-800 tw:px-3 tw:py-1 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">Oficio de recursos · {{ $oficio_recursos ? 'Guardado' : 'Pendiente' }}</span>
        <span class="tw:inline-flex tw:rounded-full tw:bg-gray-100 tw:dark:bg-gray-800 tw:px-3 tw:py-1 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">Acta de titulación · {{ $acta_titulacion?->id_autorizar ? 'Guardado' : 'Pendiente' }}</span>
        @if($estado_mencion_honorifica == 1)
        <span class="tw:inline-flex tw:rounded-full tw:bg-gray-100 tw:dark:bg-gray-800 tw:px-3 tw:py-1 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">Mención honorífica · {{ $datos_mencion_honorifica ? 'Guardado' : 'Pendiente' }}</span>
        @endif
        @if($oficio_recursos == null)
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <h4 class="tw:text-center">Registrar datos del oficio de recursos</h4>
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <form data-stepper-formulario id="form_guardar_oficio_recursos" class="" action="{{url("/titulacion/registrar_oficio_recursos/$id_alumno")}}" role="form" method="POST" >
                                    {{ csrf_field() }}
                                    <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                        <div class="tw:mb-4">
                                            <label for="fecha_oficio_recurso">Fecha de registro del oficio de recurso</label>
                                            <input class="datepicker tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="fecha_oficio_recurso" name="fecha_oficio_recurso" data-stepper-requerido="Ingresa la fecha del oficio de recursos." data-date-format="dd/mm/yyyy" placeholder="DD/MM/YYYY" value="{{ $reg_fecha_titulacion->fecha_titulacion }}" readonly required>

                                        </div>
                                    </div>
                                    <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                        <div class="tw:mb-4">
                                            <label for="numero_oficio_recurso">Número del oficio de recurso</label>
                                            <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="numero_oficio_recurso" name="numero_oficio_recurso" data-stepper-requerido="Ingresa el número del oficio de recursos." onkeyup="javascript:this.value=this.value.toUpperCase();"  value="" />
                                        </div>
                                    </div>
                                </form>
                                <div class="tw:w-full tw:lg:w-2/12 tw:px-2">
                                    <p></p>
                                    <p></p>
                                    <button type="submit" form="form_guardar_oficio_recursos" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base" id="guardar_oficio_recursos" >Guardar</button>

                                </div>
                            </div>
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <h4 class="tw:text-center">Datos del oficio de recursos</h4>
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                    <div class="tw:mb-4">
                                        <h4 class="tw:text-center">Fecha de registro del oficio de recurso</h4>
                                        <h4 class="tw:text-center" style="color: #1f6fb2">{{ $oficio_recursos->fecha_oficio_recursos }}</h4>

                                    </div>
                                </div>
                                <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                    <div class="tw:mb-4">
                                        <h4 class="tw:text-center">Número del oficio de recurso</h4>
                                        <h4 class="tw:text-center" style="color: #1f6fb2">{{ $oficio_recursos->numero_oficio_recursos }}</h4>
                                    </div>
                                </div>

                                <div class="tw:w-full tw:lg:w-2/12 tw:px-2">
                                    <p></p>
                                    <p></p>
                                    <a class="btn_edit_info tw:float-right"  ><span
                                                style="font-size:30px;"
                                                aria-hidden="true"
                                                class="fa fa-cog"
                                                data-toggle="tooltip"
                                                title="Editar datos del oficio de recursos" id="editar_oficio_recursos"></span></a>

                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
            @if($acta_titulacion->id_autorizar == 0)
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6">
                                <h4 class="tw:text-center">Registrar datos de la acta de titulacion</h4>
                                <form data-stepper-formulario id="form_guardar_datos_acta_titulacion" class="" action="{{url("/titulacion/registrar_datos_acta_titulacion/$id_alumno")}}" role="form" method="POST" >
                                    {{ csrf_field() }}
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                                            <div class="tw:mb-4">
                                                <label for="numero_acta_titulación">Número de la acta de titulación</label>
                                                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="hidden"  id="id_acta_titulacion" name="id_acta_titulacion"  value="{{ $acta_titulacion->id_acta_titulacion }}"  required>

                                                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="numero_acta_titulacion" readonly name="numero_acta_titulacion" data-stepper-requerido="Ingresa el número del acta."  value="{{ $acta_titulacion->numero_acta_titulacion }}"  required>

                                            </div>
                                        </div>
                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                            <div class="tw:mb-4">
                                                <label for="numero_libro_acta_titulacion	">Número del libro de actas de titulación</label>
                                                <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="numero_libro_acta_titulacion" readonly name="numero_libro_acta_titulacion" data-stepper-requerido="Ingresa el número del libro de actas." value="{{ $acta_titulacion->numero_libro_acta_titulacion }}"  type="text"   value="" />
                                            </div>
                                        </div>
                                        <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                            <div class="tw:mb-4">
                                                <label for="foja_acta_titulacion">Número de foja de la acta de titulación</label>
                                                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="foja_acta_titulacion" readonly name="foja_acta_titulacion" data-stepper-requerido="Ingresa la foja del acta." value="{{ $acta_titulacion->foja_acta_titulacion }}"    required>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                            <div class="tw:mb-4">
                                                <label for="hora_conformidad_acta">Hora de conformidad de la acta  de titulación</label>
                                                <input id="hora_conformidad_acta" class="time tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="time" name="hora_conformidad_acta" data-stepper-requerido="Ingresa la hora de conformidad."  />
                                            </div>
                                        </div>
                                        <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                            <div class="tw:mb-4">
                                                <label for="fecha_conformidad_acta">Fecha de conformidad de la acta  de titulación</label>
                                                <input class="datepicker tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="fecha_conformidad_acta" name="fecha_conformidad_acta" data-stepper-requerido="Ingresa la fecha de conformidad." value="{{ $reg_fecha_titulacion->fecha_titulacion }}" readonly data-date-format="dd/mm/yyyy" placeholder="DD/MM/YYYY" required>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                            <div class="tw:mb-4">
                                                <label for="hora_levantamiento_acta">Hora de levantamiento de la acta  de titulación</label>
                                                <input id="hora_levantamiento_acta" class="time tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="time" name="hora_levantamiento_acta" data-stepper-requerido="Ingresa la hora de levantamiento."  />
                                            </div>
                                        </div>
                                        <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                            <div class="tw:mb-4">
                                                <label for="fecha_levantamiento_acta">Fecha de levantamiento de la acta  de titulación</label>
                                                <input class="datepicker tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="fecha_levantamiento_acta" name="fecha_levantamiento_acta" data-stepper-requerido="Ingresa la fecha de levantamiento." value="{{ $reg_fecha_titulacion->fecha_titulacion }}" readonly data-date-format="dd/mm/yyyy" placeholder="DD/MM/YYYY" required>

                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[41.6667%] tw:px-2">
                                        <p></p>
                                        <p></p>
                                        <button type="submit" form="form_guardar_datos_acta_titulacion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base" id="guardar_acta_titulacion" >Guardar</button>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6">
                                <h4 class="tw:text-center">Datos de la acta de titulacion</h4>
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
                                        <div class="tw:mb-4">
                                            <h4 class="tw:text-center">Número de la acta de titulación</h4>
                                            <h4 class="tw:text-center" style="color: #1f6fb2">{{ $acta_titulacion->numero_acta_titulacion}}</h4>
                                        </div>
                                    </div>
                                    <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                        <div class="tw:mb-4">
                                            <h4 class="tw:text-center">Número del libro de actas de titulación</h4>
                                            <h4 class="tw:text-center" style="color: #1f6fb2">{{ $acta_titulacion->numero_libro_acta_titulacion }}</h4>
                                        </div>
                                    </div>
                                    <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                        <div class="tw:mb-4">
                                            <h4 class="tw:text-center">Número de foja de la acta de titulación</h4>
                                            <h4 class="tw:text-center" style="color: #1f6fb2">{{ $acta_titulacion->foja_acta_titulacion }}</h4>

                                        </div>
                                    </div>

                                </div>
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                        <div class="tw:mb-4">
                                            <h4 class="tw:text-center">Hora de conformidad de la acta  de titulación</h4>
                                            <h4 class="tw:text-center" style="color: #1f6fb2">{{ $acta_titulacion->hora_conformidad_acta }}</h4>
                                        </div>
                                    </div>
                                    <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                        <div class="tw:mb-4">
                                            <h4 class="tw:text-center">Fecha de conformidad de la acta  de titulación</h4>
                                            <h4 class="tw:text-center" style="color: #1f6fb2">{{ $reg_fecha_titulacion->fecha_titulacion }}</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                        <div class="tw:mb-4">
                                            <h4 class="tw:text-center">Hora de levantamiento de la acta  de titulación</h4>
                                            <h4 class="tw:text-center" style="color: #1f6fb2">{{ $acta_titulacion->hora_levantamiento_acta }}</h4>
                                        </div>
                                    </div>
                                    <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                        <div class="tw:mb-4">
                                            <h4 class="tw:text-center">Fecha de levantamiento de la acta  de titulación</h4>
                                            <h4 class="tw:text-center" style="color: #1f6fb2">{{ $reg_fecha_titulacion->fecha_titulacion }}</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[33.3333%] tw:px-2">
                                        <p></p>
                                        <p></p>
                                        <a class="btn_edit_info tw:float-right"  ><span
                                                    style="font-size:30px;"
                                                    aria-hidden="true"
                                                    class="fa fa-cog"
                                                    data-toggle="tooltip"
                                                    title="Editar datos del acta de titulación" id="editar_datos_titulacion"></span></a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                @if($estado_mencion_honorifica == 1)
                    @if($datos_mencion_honorifica != '')
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                    <div class="tw:p-5 tw:sm:p-6">
                                        <h4 class="tw:text-center">Datos de la  mención honorífica</h4>
                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                            <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                                <div class="tw:mb-4">
                                                    <h4 class="tw:text-center">Número de registro de la mencion honorífica</h4>
                                                    <h4 class="tw:text-center" style="color: #1f6fb2">{{  $datos_mencion_honorifica->no_registro }}</h4>

                                                </div>
                                            </div>
                                            <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                                <div class="tw:mb-4">
                                                    <h4 class="tw:text-center">Número de libro de registro</h4>
                                                    <h4 class="tw:text-center" style="color: #1f6fb2">{{  $datos_mencion_honorifica->libro_registro }}</h4>
                                                </div>
                                            </div>


                                        </div>

                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                            <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[41.6667%] tw:px-2">
                                                <p></p>
                                                <p></p>
                                                <a class="btn_edit_info tw:float-right"  ><span
                                                            style="font-size:30px;"
                                                            aria-hidden="true"
                                                            class="fa fa-cog"
                                                            data-toggle="tooltip"
                                                            title="Editar datos de la  mención honorifica" id="editar_mencion_honorifica"></span></a>
                                            </div>
                                        </div>



                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[41.6667%] tw:px-2">

                                <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base" id="guardar_autorizacion" >Autorizar datos</button>

                                <p><br></p>
                            </div>
                        </div>

                        <x-panel.modal id="modal_modificar_mencion_honorifica" tamano="lg" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                                    <form id="form_mod_mencion_honorifica" class="" action="{{url("/titulacion/guardar_modificacion_mencion_honorifica/$id_alumno")}}" role="form" method="POST" >
                                        {{ csrf_field() }}
                                        <div class="tw:px-6 tw:pt-6 tw:pr-14">
                                            
                                            <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar datos de la mención honorifica</h4>
                                        </div>
                                        <div class="tw-modal-cuerpo">
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                                    <div class="tw:mb-4">
                                                        <label for="numero_acta_titulación">Número de registro de la mencion honorifica</label>
                                                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="numero_registro" name="no_registro" onkeyup="javascript:this.value=this.value.toUpperCase();" value="{{$datos_mencion_honorifica->no_registro}}"  required>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                                    <div class="tw:mb-4">
                                                        <label for="libro_registro ">Número de libro de registro</label>
                                                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="number"  id="libro_registro" name="libro_registro" value="{{ $datos_mencion_honorifica->libro_registro}}"   required>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                                            <button   type="submit" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Guardar modificación</button>
                                        </div>
                                    </form>
                                
                            
                        </x-panel.modal>
                    @else
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                    <div class="tw:p-5 tw:sm:p-6">
                                        <h4 class="tw:text-center">Registrar datos de la  mención honorifica</h4>
                                        <form data-stepper-formulario id="form_guardar_datos_mencion" class="" action="{{url("/titulacion/registrar_datos_mencion/$id_alumno")}}" role="form" method="POST" >
                                            {{ csrf_field() }}
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[8.3333%] tw:px-2">
                                                    <div class="tw:mb-4">
                                                        <label for="numero_acta_titulación">Número de registro de la mencion honorifica</label>
                                                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="int"  id="numero_registro" name="no_registro" data-stepper-requerido="Ingresa el número de registro de la mención."  value="{{  $numero_mencion_honorifica }}"  required>

                                                    </div>
                                                </div>
                                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                    <div class="tw:mb-4">
                                                        <label for="libro_registro ">Número de libro de registro</label>
                                                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="number"  id="libro_registro" name="libro_registro" data-stepper-requerido="Ingresa el libro de registro de la mención." value="{{ $libro_mencion_honorifica }}"   required>

                                                    </div>
                                                </div>
                                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                                    <div class="tw:mb-4">
                                                        <label for="numero_libro_acta_titulacion">Fecha de registro de la mencion honorifica</label>
                                                        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_registro_mencion" name="fecha_registro_mencion" value="{{ $reg_fecha_titulacion->fecha_titulacion }}" readonly type="text"   value="" />
                                                    </div>
                                                </div>


                                            </div>

                                        </form>
                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                            <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[41.6667%] tw:px-2">
                                                <p></p>
                                                <p></p>
                                                <button type="submit" form="form_guardar_datos_mencion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base" id="guardar_mencion_honorifica" >Guardar</button>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    @else
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[41.6667%] tw:px-2">

                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base" id="guardar_autorizacion" >Autorizar datos</button>

                        <p><br></p>
                    </div>
                </div>
                    @endif
            @endif

            @endif
    </section>
        <x-panel.stepper-navegacion />
    </div>
            <x-panel.modal id="modal_modificar_oficio_recursos" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                        <form id="form_agregar_periodo" class="" action="{{url("/titulacion/guardar_modificacion_oficio_recursos/$id_alumno")}}" role="form" method="POST" >
                            {{ csrf_field() }}
                            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                                
                                <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar datos del oficio recursos</h4>
                            </div>
                            <div class="tw-modal-cuerpo">
                                <div id="contenedor_modificar_oficio_recursos">
                                </div>
                            </div>
                            <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                                <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                                <button  id="guardar_mod_rec" type="submit" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Guardar modificación</button>
                            </div>
                        </form>
                    
                
            </x-panel.modal>

            <x-panel.modal id="modal_modificar_acta_titulacion" tamano="lg" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                        <form id="form_mod_acta_titulacion" class="" action="{{url("/titulacion/guardar_modificacion_acta_titulacion/$id_alumno")}}" role="form" method="POST" >
                            {{ csrf_field() }}
                            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                                
                                <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar datos de la acta de titulación</h4>
                            </div>
                            <div class="tw-modal-cuerpo">
                                <div id="contenedor_modificar_acta_titulacion">
                                </div>
                            </div>
                            <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                                <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                                <button  id="guardar_mod_acta" type="submit" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Guardar modificación</button>
                            </div>
                        </form>
                    
                
            </x-panel.modal>

        @endif
        <style >
            /*
Full screen Modal
*/
            .fullscreen-modal .modal-dialog {
                margin: 0;
                margin-right: auto;
                margin-left: auto;
                width: 100%;
            }
            @media (min-width: 768px) {
                .fullscreen-modal .modal-dialog {
                    width: 750px;
                }
            }
            @media (min-width: 992px) {
                .fullscreen-modal .modal-dialog {
                    width: 970px;
                }
            }
            @media (min-width: 1200px) {
                .fullscreen-modal .modal-dialog {
                    width: 1500px;
                }
            }
        </style>
        <x-panel.modal id="modal_modificar_dat_al" tamano="lg" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                    <form id="form_mod_dat_al" class="" action="{{url("/titulacion/guardar_modificacion_dat_estudiante/$id_alumno")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                        <div class="tw:px-6 tw:pt-6 tw:pr-14">
                            
                            <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar datos del estudiante</h4>
                        </div>
                        <div class="tw-modal-cuerpo">
                            <div id="contenedor_modificar_dat_al">
                            </div>
                        </div>
                        <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                            <button  id="guardar_mod_dat" type="submit" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Guardar modificación</button>
                        </div>
                    </form>
                
            
        </x-panel.modal>


        <x-panel.modal id="modal_autorizacion" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                    <form  class="" action="{{url("/titulacion/guardar_autorizaciondatos_registrados/$id_alumno")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                        <div class="tw:px-6 tw:pt-6 tw:pr-14">
                            
                            <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Autorizacion de datos del estudiante</h4>
                        </div>
                        <div class="tw-modal-cuerpo">
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                    <h4>¿ Seguro que quieres autorizar los datos registrados del estudiante ?</h4>
                                </div>
                            </div>
                        </div>
                        <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                            <button   type="submit" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Aceptar</button>
                        </div>
                    </form>
                
            
        </x-panel.modal>


    @endif
    @include('partials.panel.stepper-secciones')

    <script type="text/javascript">
        $(document).ready( function() {
            $('#guardar_mod_rec').click(function (){
                swal({
                    type: "success",
                    title: "Registro exitoso",
                    showConfirmButton: false,
                    timer: 1500
                });
            });
            $( '.fecha_inicio_prep').datepicker({
                pickTime: false,
                autoclose: true,
                language: 'es',

            });
            $( '.fecha_final_prep').datepicker({
                pickTime: false,
                autoclose: true,
                language: 'es',

            });
            $( '.fecha_ingreso_tec').datepicker({
                pickTime: false,
                autoclose: true,
                language: 'es',

            });
            $( '.fecha_egreso_tec').datepicker({
                pickTime: false,
                autoclose: true,
                language: 'es',

            });
            $( '.fecha_oficio_rec').datepicker({
                pickTime: false,
                autoclose: true,
                language: 'es',

            });

            $( '.fecha_conformidad').datepicker({
                pickTime: false,
                autoclose: true,
                language: 'es',

            });

            $( '.fecha_levantamiento_a').datepicker({
                pickTime: false,
                autoclose: true,
                language: 'es',

            });

            $("#editar_oficio_recursos").click(function (){

                var id_alumno={{ $id_alumno }};

                $.get("/titulacion/modificar_oficio_recursos/"+id_alumno,function(request){
                    $("#contenedor_modificar_oficio_recursos").html(request);
                    $("#modal_modificar_oficio_recursos").modal('show');

                });
            });
            $("#editar_mencion_honorifica").click(function (){
                    $("#modal_modificar_mencion_honorifica").modal('show');
            });

            $("#editar_datos_titulacion").click(function (){

                var id_alumno={{ $id_alumno }};

                $.get("/titulacion/modificar_datos_acta_titulacion/"+id_alumno,function(request){
                    $("#contenedor_modificar_acta_titulacion").html(request);
                    $("#modal_modificar_acta_titulacion").modal('show');

                });
            });
            $("#guardar_mod_acta").click(function (){
                var numero_acta_ti = $("#numero_acta_ti").val();

                if(numero_acta_ti != ''){

                    var numero_libro_acta_ti = $("#numero_libro_acta_ti").val();
                    if(numero_libro_acta_ti != ''){

                        var foja_acta_ti = $("#foja_acta_ti").val();
                        if(foja_acta_ti != ''){

                            var hora_conformidad_acta_ti = $("#hora_conformidad_acta_ti").val();
                            if(hora_conformidad_acta_ti != ''){

                                var fecha_conformidad_acta_ti = $("#fecha_conformidad_acta_ti").val();
                                if(fecha_conformidad_acta_ti != ''){

                                    var hora_levantamiento_acta_ti = $("#hora_levantamiento_acta_ti").val();
                                    if(hora_levantamiento_acta_ti != ''){

                                        var fecha_levantamiento_acta_ti = $("#fecha_levantamiento_acta_ti").val();
                                        if(fecha_levantamiento_acta_ti != ''){

                                            $("#form_mod_acta_titulacion").submit();
                                            $("#guardar_mod_acta").attr("disabled", true);
                                            swal({
                                                type: "success",
                                                title: "Modificación exitosa",
                                                showConfirmButton: false,
                                                timer: 1500
                                            });
                                        }
                                        else{
                                            swal({
                                                position: "top",
                                                type: "warning",
                                                title: "Selecciona la fecha de levantamiento de la acta  de titulación.",
                                                showConfirmButton: false,
                                                timer: 3500
                                            });
                                        }
                                    }
                                    else{
                                        swal({
                                            position: "top",
                                            type: "warning",
                                            title: "Selecciona la hora de levantamiento de la acta  de titulación.",
                                            showConfirmButton: false,
                                            timer: 3500
                                        });
                                    }
                                }
                                else{
                                    swal({
                                        position: "top",
                                        type: "warning",
                                        title: "Selecciona la fecha de conformidad de la acta  de titulación.",
                                        showConfirmButton: false,
                                        timer: 3500
                                    });
                                }
                            }
                            else{
                                swal({
                                    position: "top",
                                    type: "warning",
                                    title: "Selecciona la hora de conformidad de la acta  de titulación.",
                                    showConfirmButton: false,
                                    timer: 3500
                                });
                            }
                        }
                        else{
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa número de foja de la acta de titulación.",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    else{
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Ingresa número del libro de actas de titulación.",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                }else{
                    swal({
                        position: "top",
                        type: "warning",
                        title: "Ingresa número de la acta de titulación.",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }
            });
            $("#editar_datos_alumnos").click(function (){
                var id_alumno={{ $id_alumno }};

                $.get("/titulacion/modificar_datos_estudiante_dep/"+id_alumno,function(request){
                    $("#contenedor_modificar_dat_al").html(request);
                    $("#modal_modificar_dat_al").modal('show');

                });
            });
            $("#guardar_mod_dat").click(function (){
                swal({
                    type: "success",
                    title: "Modificación exitosa",
                    showConfirmButton: false,
                    timer: 1500
                });
            });
            $("#guardar_autorizacion").click(function (){
                $("#modal_autorizacion").modal('show');

            });
        });


    </script>
</div>
@endsection