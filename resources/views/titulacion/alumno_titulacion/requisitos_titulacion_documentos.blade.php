@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app', ['vue' => true, 'axios' => true])
@include('partials.panel.formularios')
@section('content')
<div class="tw-pantalla">

    <main class="tw:w-full tw:lg:w-full tw:px-2">


        <x-panel.encabezado titulo="Enviar documentación de los requisitos de titulación" :migas="['Titulación' => null]" />

        <div id="envio_doc" x-ignore data-carga-axios>
            <template v-if="docu.id_estado_enviado  == 0 || docu.id_estado_enviado  == 1 || docu.id_estado_enviado  == 2 || docu.id_estado_enviado  == 3">
            <template v-if="fecha_activa == 0 ">

                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div  class="tw:w-full tw:lg:w-10/12 tw:xl:ml-[8.3333%] tw:px-2">
                        <x-panel.alerta tipo="error" class="tw:mb-4">La fecha límite de registro de tu documentación expiro, verifica con el departamento de titulación.</x-panel.alerta>
                    </div>
                </div>
            </template>
            <template v-if="fecha_activa == 1 ">

                <template v-if="est_actual_doc_al == 0 ">
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:max-w-2xl tw:px-2">
                            <div class="tw:mb-4">
                                <label for="nombre_proyecto">Ingresa tu correo electronico. (En el se te notificará, el estado que se encuentra tu documentación, si tienes que corregir o se encuentra autorizada).<b class="tw:text-red-600 tw:dark:text-red-400 tw:text-lg" >*</b></label>
                                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  id="correo_electronico" name="correo_electronico" type="email" v-model="correo_electronico"  placeholder="Ingresa tu correo electronico" required/>
                            </div>
                        </div>
                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:px-2">
                    <button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" v-on:click="abrir_guardar_correo();"  :disabled="estado_guardar_correo">Guardar</button>
                        </div>
                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                       <p class="tw:w-full"></p>
                    </div>
                </template>
                <template v-if="est_actual_doc_al == 1 ">
                    <template v-if="docu.id_estado_enviado  == 0">
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:max-w-2xl tw:px-2">
                                <div class="tw:mb-4">
                                    <label for="nombre_proyecto">Modificar  correo electronico<b class="tw:text-red-600 tw:dark:text-red-400 tw:text-lg" >*</b></label>
                                    <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  id="correo_electronico" name="correo_electronico" type="email" v-model="docu.correo_electronico"  placeholder="Ingresa tu correo electronico" required/>
                                </div>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:px-2">
                                <button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" v-on:click="abrir_modificar_correo();"  >Modificar</button>
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:px-2">
                                <p class="tw:text-red-600 tw:dark:text-red-400" ><b>Nota: El documento se deben escanear y guardar en un pdf legible</b></p>
                            </div>
                        </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div  class="tw:w-full tw:lg:w-10/12 tw:xl:ml-[8.3333%] tw:px-2">
                        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:bg-white tw:dark:border-gray-800 tw:dark:bg-white/[0.03]">
<table id="tabla_envio" class="tw-tabla tw-tabla-rayas">

                            <thead>
                            <tr>

                                <th>Requisito</th>
                                <th>Ver documento</th>
                                <th>Acción</th>

                            </tr>
                            </thead>

                            <tbody>
                            <tr>
                                <td>Acta de nacimiento</td>
                                <template v-if="docu.evi_acta_nac  == 0">
                                <th></th>
                                <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_acta=false, abrirModal_agregar_acta();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_acta_nac  == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_acta_nac   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_acta=true, abrirModal_agregar_acta();" >Modificar</button></td>
                                </template>
                            </tr>
                            <tr>
                                <td>Curp</td>
                                <template v-if="docu.evi_curp  == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_curp=false, abrirModal_agregar_curp();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_curp  == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_curp   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_curp=true, abrirModal_agregar_curp();">Modificar</button></td>
                                </template>
                            </tr>
                            <tr>
                                <td>Certificado de preparatoria  <b class="tw:text-red-600 tw:dark:text-red-400" >(Documento legalizado y escaneado por los dos lados)</b></td>
                                <template v-if="docu.evi_certificado_prep  == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_certificado_prepa=false, abrirModal_agregar_certificado_prepa();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_certificado_prep  == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_certificado_prep   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_certificado_prepa=true, abrirModal_agregar_certificado_prepa();">Modificar</button></td>
                                </template>
                            </tr>
                            <tr>
                                <td>Certificado del TESVB <b class="tw:text-red-600 tw:dark:text-red-400" >(Documento escaneado por los dos lados)</b></td>
                                <template v-if="docu.evi_certificado_tesvb  == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_certificado_tesvb=false, abrirModal_agregar_tesvb();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_certificado_tesvb  == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_certificado_tesvb   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_certificado_tesvb=true, abrirModal_agregar_tesvb();">Modificar</button></td>
                                </template>
                            </tr>
                            <tr>
                                <td>Constancia de liberación del Servicio Social</td>
                                <template v-if="docu.evi_constancia_ss  == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_constancia_ss=false, abrirModal_agregar_constancia_ss();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_constancia_ss  == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_constancia_ss   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_constancia_ss=true, abrirModal_agregar_constancia_ss();">Modificar</button></td>
                                </template>
                            </tr>

                            <template v-if="veri_constancia_ingles == 1">{{--alumnos de no. cuenta menor 2010--}}
                                <tr>
                                    <td>Constancia de  acreditación del idioma ingles</td>
                                    <template v-if="docu.evi_certificado_acred_ingles  == 0">
                                        <th></th>
                                        <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_certificado_ingles=false, abrirModal_agregar_certificado_ingles();" >Agregar</button></td>
                                    </template>
                                    <template v-if="docu.evi_certificado_acred_ingles  == 1">
                                        <th><a  target="_blank" href="/titulacion/@{{docu.pdf_certificado_acred_ingles   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                        <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_certificado_ingles=true, abrirModal_agregar_certificado_ingles();">Modificar</button></td>
                                    </template>
                                </tr>
                            </template>
                            <template v-if="veri_constancia_ingles == 2">
                                <template v-if="ingles.estado_cert == 1">
                                    <tr>
                                    <td>Constancia de  acreditación del idioma ingles</td>
                                        <td class="tw:text-red-800 tw:dark:text-red-400" >El departamento de Actividades Culturales y Deportivas no ha subido al sistema tu certificado de Acreditación del Idioma Ingles.</td>

                                        <td></td>
                                     </tr>
                                </template>
                                <template v-if="ingles.estado_cert == 2">
                                    <tr>
                                    <td>Constancia de  acreditación del idioma ingles</td>
                                    <th><a  target="_blank" href="/certificado_ingles/@{{ingles.pdf_certificado   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                        <td class="tw:text-red-800 tw:dark:text-red-400" ></td>
                                    <tr>
                                </template>
                            </template>
                            <template v-if="veri_egel  == 1">
                            <tr>
                                <td>Reporte individual de resultados del EGEL (Ceneval)</td>
                                <template v-if="docu.evi_reporte_result_egel   == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_reporte_result_egel=false, abrirModal_agregar_reporte_result_egel();" >Agregar</button></td>
                                </template>
                                <template v-if="docu. 	evi_reporte_result_egel   == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_reporte_result_egel   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_reporte_result_egel=true, abrirModal_agregar_reporte_result_egel();" >Modificar</button></td>
                                </template>
                            </tr>
                            </template>
                            <tr>
                                <td>Opción de Titulación</td>
                                <template v-if="docu.evi_opcion_titulacion   == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_opcion_titulacion=false, abrirModal_agregar_opciones_titulacion();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_opcion_titulacion   == 1  || docu.evi_opcion_titulacion   == 2">
                                    <template v-if="docu.id_opcion_titulacion   == 1">
                                        <th>
                                            <b>I. Informe tecnico de residencia profesional</b> <br>
                                            Caratula final de residencia <br>

                                            <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>

                                    </template>

                                    <template v-if="docu.id_opcion_titulacion   == 2 || docu.id_opcion_titulacion   == 3 ||
                                     docu.id_opcion_titulacion   == 4 || docu.id_opcion_titulacion   == 5 ||
                                     docu.id_opcion_titulacion   == 6 || docu.id_opcion_titulacion   == 9 ||
                                     docu.id_opcion_titulacion   == 10 || docu.id_opcion_titulacion   == 11">
                                        <template v-if="docu.id_opcion_titulacion   == 2">
                                            <th>
                                                <b>II. Proyecto de Innovación</b> <br>
                                                Constancia de Viabilidad <br>

                                                <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                            </th>

                                        </template>
                                        <template v-if="docu.id_opcion_titulacion   == 3">
                                            <th>
                                                <b>III. Proyecto de investigación</b> <br>
                                                Constancia de Viabilidad <br>

                                                <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                            </th>

                                        </template>
                                        <template v-if="docu.id_opcion_titulacion   == 4">
                                            <th>
                                                <b>IV. Informe de Estancia</b> <br>
                                                Constancia de Viabilidad <br>

                                                <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                            </th>

                                        </template>
                                        <template v-if="docu.id_opcion_titulacion   == 5">
                                            <th>
                                                <b>V. Tesis</b> <br>
                                                Constancia de Viabilidad <br>

                                                <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                            </th>

                                        </template>
                                        <template v-if="docu.id_opcion_titulacion   == 6">
                                            <th>
                                                <b>VI. Tesina</b> <br>
                                                Constancia de Viabilidad <br>

                                                <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                            </th>

                                        </template>
                                        <template v-if="docu.id_opcion_titulacion   == 9">
                                            <th>
                                                <b>VII. Otros : Experiencia Profesional</b> <br>
                                                Constancia de Viabilidad <br>

                                                <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                            </th>

                                        </template>
                                        <template v-if="docu.id_opcion_titulacion   == 10">
                                            <th>
                                                <b>VII. Otros : Incubación de negocio</b> <br>
                                                Constancia de Viabilidad <br>

                                                <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                            </th>

                                        </template>
                                        <template v-if="docu.id_opcion_titulacion   == 11">
                                            <th>
                                                <b>VII. Otros : Modalidad dual</b> <br>
                                                Constancia de estudios en el programa dual <br>

                                                <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                            </th>

                                        </template>
                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 7 || docu.id_opcion_titulacion   == 8">
                                        <template v-if="docu.id_opcion_titulacion   == 7">
                                            <th>
                                                <b>VII. Otros : Ceneval</b> <br>
                                                Testimonio del examen EGEL  <br>

                                                <a  target="_blank" href="/titulacion/@{{ docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>

                                            </th>

                                        </template>
                                        <template v-if="docu.id_opcion_titulacion   == 8">
                                            <th>
                                                <b>VII. Otros : Examen por área del conocimiento</b> <br>
                                                No se necesita documento <br>

                                            </th>

                                        </template>

                                    </template>
                                       <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_opcion_titulacion=true, abrirModal_agregar_opciones_titulacion();">Modificar</button></td>
                                </template>
                            </tr>
                            <template v-if="veri_anterior_10   == 0">
                                <tr>
                                    <td>Acta de residencia profesional</td>
                                    <template v-if="docu.evi_acta_residencia   == 0">
                                        <th></th>
                                        <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_acta_residencia=false, abrirModal_agregar_acta_residencia();" >Agregar</button></td>
                                    </template>
                                    <template v-if="docu.evi_acta_residencia   == 1">
                                        <th><a  target="_blank" href="/titulacion/@{{docu.pdf_acta_residencia   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                        <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_acta_residencia=true, abrirModal_agregar_acta_residencia();">Modificar</button></td>
                                    </template>
                                </tr>

                            </template>
                            <tr>
                                <td>Pago de registro de título profesional de licenciatura con timbre holograma </td>
                                <template v-if="docu.evi_pago_titulo   == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_titulo=false, abrirModal_agregar_pago_titulo();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_pago_titulo   == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_pago_titulo   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_titulo=true, abrirModal_agregar_pago_titulo();">Modificar</button></td>
                                </template>
                            </tr>
                            <tr>
                                <td>Pago de constancia de no adeudo</td>
                                <template v-if="docu.evi_pago_contancia   == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_contancia=false, abrirModal_agregar_pago_contancia();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_pago_contancia   == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_pago_contancia   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_contancia=true, abrirModal_agregar_pago_contancia();">Modificar</button></td>
                                </template>
                            </tr>

                            <tr>
                                <td>Pago de derecho de titulación</td>
                                <template v-if="docu.evi_pago_derecho_ti   == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_derecho_ti=false, abrirModal_agregar_pago_derecho_ti();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_pago_derecho_ti   == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_pago_derecho_ti   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_derecho_ti=true, abrirModal_agregar_pago_derecho_ti();">Modificar</button></td>
                                </template>
                            </tr>
                            <tr>
                                <td>Pago de integrantes a jurado</td>
                                <template v-if="docu.evi_pago_integrante_jurado   == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_integrante_jurado=false, abrirModal_agregar_pago_integrante_jurado();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_pago_integrante_jurado   == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_pago_integrante_jurado   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_integrante_jurado=true, abrirModal_agregar_pago_integrante_jurado();">Modificar</button></td>
                                </template>
                            </tr>
                            <tr>
                                <td>Pago por concepto de autenticación de títulos profesionales diplomas o grados académicos electrónicos, para escuelas estatales oficiales o particulares incorporadas de: licenciatura o posgrado, por cada uno.</td>
                                <template v-if="docu.evi_pago_concepto_autenticacion   == 0">
                                    <th></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_concepto_autenticacion=false, abrirModal_pago_concepto_autenticacion();" >Agregar</button></td>
                                </template>
                                <template v-if="docu.evi_pago_concepto_autenticacion   == 1">
                                    <th><a  target="_blank" href="/titulacion/@{{docu.pdf_pago_concepto_autenticacion   }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a></th>
                                    <td><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificar_pago_concepto_autenticacion=true, abrirModal_pago_concepto_autenticacion();">Modificar</button></td>
                                </template>
                            </tr>



                            </tbody>
                        </table>
</div>
                    </div>
                </div>
                        @include('titulacion.alumno_titulacion.enviar_doc_requisitos')
                    </template>
                    <template v-if="docu.id_estado_enviado  == 1">
                        <x-panel.alerta tipo="exito" class="tw:mb-4">Se envio correctamente tu documentación al Departamento de Titulación para su revisión</x-panel.alerta>
                    </template>
                    <template v-if="docu.id_estado_enviado  == 2">
                        @include('titulacion.alumno_titulacion.correccion_doc_alumno')
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:px-2">

                                <button  class="tw:w-full tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" v-on:click="abrirModalenviar_correciones();" >Enviar correcciones de Documentación</button>


                            </div>
                        </div>
                    </template>
                    <template v-if="docu.id_estado_enviado  == 3">
                        <x-panel.alerta tipo="exito" class="tw:mb-4">Se envio correctamente tu documentación al Departamento de Titulación para su revisión</x-panel.alerta>
                    </template>
                </template>
            </template>
            </template>
            <template v-if="docu.id_estado_enviado  == 4">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div  class="tw:w-full tw:lg:w-10/12 tw:xl:ml-[8.3333%] tw:px-2">
                        <x-panel.alerta tipo="exito" class="tw:mb-4">Tu documentación se encuentra autorizada por el departamento de titulación. El siguiente paso es registrar tus datos personales.</x-panel.alerta>
                    </div>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:px-2">
                        <a class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="{{asset('/titulacion/ver_documentacion_autorizada_alumno/'.$id_alumno )}}" >Ver documentación</a>
                    </div>
                </div>
            </template>

            @include('titulacion.alumno_titulacion.modal_reg_acta')
            @include('titulacion.alumno_titulacion.modal_reg_curp')
            @include('titulacion.alumno_titulacion.modal_reg_certificado_prepa')
            @include('titulacion.alumno_titulacion.modal_certificado_tec')
            @include('titulacion.alumno_titulacion.modal_reg_contancia_ss')
            @include('titulacion.alumno_titulacion.modal_certificado_ingles')
            @include('titulacion.alumno_titulacion.modal_reg_reporte_egel')
            @include('titulacion.alumno_titulacion.modal_opciones_titulacion')
            @include('titulacion.alumno_titulacion.modal_enviar_requisitos')
            @include('titulacion.alumno_titulacion.modal_enviar_correcciones')
            @include('titulacion.alumno_titulacion.modal_pago_titulo')
            @include('titulacion.alumno_titulacion.modal_pago_constancia')
            @include('titulacion.alumno_titulacion.modal_pago_derecho_titulacion')
            @include('titulacion.alumno_titulacion.modal_pago_integrantes')
            @include('titulacion.alumno_titulacion.modal_acta_residencia')
            @include('titulacion.alumno_titulacion.modal_pago_concepto_autenticacion')
        </div>

    </main>

    <script>
        new Vue({
            el:"#envio_doc",

            data(){
                return {

                    //lo inicialisamos el array
                    documentacion:[],
                    fecha_activa:[],
                    est_actual_doc_al:[],
                    veri_constancia_ingles:[],
                    estado_certi_in:[],
                    opciones_titulacion:[],
                    veri_egel:[],
                    veri_anterior_10:[],

                    estado_guardar_correo:false,
                    guardandoRequisito:false,
                    editandoDocumento:false,

                    correo_electronico:"",
                    estadoguardar:false,

                    docu:{
                        id_requisitos:0,
                        id_alumno :0,

                        evi_acta_nac:0,
                        comentario_acta_nac:"",
                        pdf_acta_nac:"",
                        estado_acta_nac :0,
                        cal_acta_nac:0,

                        evi_curp:0,
                        comentario_curp:"",
                        pdf_curp:"",
                        estado_curp :0,

                        evi_certificado_prep:0,
                        comentario_certificado_prep:"",
                        pdf_certificado_prep:"",
                        estado_certificado_prep :0,

                        evi_certificado_tesvb:0,
                        comentario_certificado_tesvb:"",
                        pdf_certificado_tesvb:"",
                        estado_certificado_tesvb :0,

                        evi_constancia_ss:0,
                        comentario_constancia_ss:"",
                        pdf_constancia_ss:"",
                        estado_constancia_ss :0,

                        evi_certificado_acred_ingles:0,
                        comentario_certificado_acred_ingles:"",
                        pdf_certificado_acred_ingles:"",
                        estado_certificado_acred_ingles :0,

                        evi_reporte_result_egel:0,
                        comentario_reporte_result_egel:"",
                        pdf_reporte_result_egel:"",
                        estado_reporte_result_egel:0,

                        id_opcion_titulacion:0,


                        evi_opcion_titulacion:0,
                        comentario_opcion_titulacion:"",
                        pdf_opcion_titulacion:"",
                        estado_opcion_titulacion :0,

                        evi_pago_titulo:0,
                        comentario_pago_titulo:"",
                        pdf_pago_titulo:"",
                        estado_pago_titulo :0,

                        evi_pago_contancia:0,
                        comentario_pago_contancia:"",
                        pdf_pago_contancia:"",
                        estado_pago_contancia :0,

                        evi_pago_derecho_ti:0,
                        comentario_pago_derecho_ti:"",
                        pdf_pago_derecho_ti:"",
                        estado_pago_derecho_ti :0,

                        evi_pago_integrante_jurado:0,
                        comentario_pago_integrante_jurado:"",
                        pdf_pago_integrante_jurado:"",
                        estado_pago_integrante_jurado :0,

                        evi_acta_residencia:0,
                        comentario_acta_residencia:"",
                        pdf_acta_residencia:"",
                        estado_acta_residencia :0,

                        evi_pago_concepto_autenticacion:0,
                        comentario_pago_concepto_autenticacion:"",
                        pdf_pago_concepto_autenticacion:"",
                        estado_pago_concepto_autenticacion :0,

                        correo_electronico:"",
                        id_estado_enviado:0,


                    },
                    ingles:{
                        id_certificado_acreditacion:0,
                        pdf_certificado:"",
                        id_alumno:0,
                        estado_cert:0,
                    },
                    modificar_acta:false,
                    modificar_curp:false,
                    modificar_certificado_prepa:false,
                    modificar_certificado_tesvb:false,
                    modificar_constancia_ss:false,
                    modificar_certificado_ingles:false,
                    modificar_opcion_titulacion:false,
                    modificar_reporte_result_egel:false,
                    modificar_pago_titulo:false,
                    modificar_pago_contancia:false,
                    modificar_pago_derecho_ti:false,
                    modificar_pago_integrante_jurado:false,
                    modificar_acta_residencia:false,
                    modificar_pago_concepto_autenticacion:false,
                }
            },
            computed: {
                documentoOpcionTitulacion(){
                    const opcion = Number(this.docu.id_opcion_titulacion);
                    if ([2, 3, 4, 5, 6, 9, 10].includes(opcion)) {
                        return 'Constancia de viabilidad en PDF';
                    }

                    const documentos = {
                        1: 'Carátula final de residencia en PDF',
                        7: 'Testimonio del examen EGEL en PDF',
                        11: 'Constancia de estudios en el programa dual en PDF',
                    };
                    return documentos[opcion] || '';
                },
            },
            methods: {
                //meetodo para mostrar tabla
                async Documentacion() {
                    //llamar datos al controlador
                    // Indicador de carga del sistema (resources/js/carga.js): círculo, logo y mensaje.
                    // Al abrir la pantalla este script corre antes que panel.js: se muestra en cuanto esté listo.
                    let cargaTerminada = false;
                    const mostrarCarga = () => {
                        if (!cargaTerminada && window.TesvbCarga) {
                            TesvbCarga.mostrar('Cargando documentación…', 'Estamos consultando tus requisitos de titulación. No cierres ni recargues la página.');
                        }
                    };
                    if (window.TesvbCarga) {
                        mostrarCarga();
                    } else {
                        document.addEventListener('DOMContentLoaded', mostrarCarga, { once: true });
                    }
                    try {
                    const contar = await axios.get('/titulacion/estado_actual_fecha/{{$id_alumno}}');
                    this.fecha_activa = contar.data;
                    const verificacion_reg_doc = await axios.get('/titulacion/est_actual_doc_al/{{$id_alumno}}');
                    this.est_actual_doc_al = verificacion_reg_doc.data;
                    const verificacion_const_ing = await axios.get('/titulacion/veri_constancia_ingles/{{$id_alumno}}');
                    this.veri_constancia_ingles = verificacion_const_ing.data;
                    const veri_egel_al= await axios.get('/titulacion/veri_egel_al/{{$id_alumno}}');
                    this.veri_egel = veri_egel_al.data;
                    const veri_ante_2010= await axios.get('/titulacion/veri_ante_2010/{{$id_alumno}}');
                    this.veri_anterior_10 = veri_ante_2010.data;



                    if(this.veri_constancia_ingles == 2){
                        const certificado_ingles = await axios.get('/titulacion/status_certi_ingles/{{$id_alumno}}');
                        this.estado_certi_in = certificado_ingles.data;
                         this.ingles.id_certificado_acreditacion=this.estado_certi_in[0].id_certificado_acreditacion;
                        this.ingles.pdf_certificado=this.estado_certi_in[0].pdf_certificado;
                        this.ingles.id_alumno=this.estado_certi_in[0].id_alumno;
                        this.ingles.estado_cert=this.estado_certi_in[0].estado_cert;
                    }
                    if(this.est_actual_doc_al > 0){
                        const doc = await axios.get('/titulacion/documentacion_alumno/{{$id_alumno}}');
                        this.documentacion = doc.data;

                        this.docu.id_requisitos =this.documentacion[0].id_requisitos;
                        this.docu.id_alumno =this.documentacion[0].id_alumno;

                        this.docu.evi_acta_nac =this.documentacion[0].evi_acta_nac;
                        this.docu.comentario_acta_nac =this.documentacion[0].comentario_acta_nac;
                        this.docu.pdf_acta_nac =this.documentacion[0].pdf_acta_nac;
                        this.docu.estado_acta_nac =this.documentacion[0].estado_acta_nac;
                        this.docu.cal_acta_nac  =this.documentacion[0].cal_acta_nac ;

                        this.docu.evi_curp =this.documentacion[0].evi_curp;
                        this.docu.comentario_curp =this.documentacion[0].comentario_curp;
                        this.docu.pdf_curp =this.documentacion[0].pdf_curp;
                        this.docu.estado_curp =this.documentacion[0].estado_curp;

                        this.docu.evi_certificado_prep =this.documentacion[0].evi_certificado_prep;
                        this.docu.comentario_certificado_prep =this.documentacion[0].comentario_certificado_prep;
                        this.docu.pdf_certificado_prep =this.documentacion[0].pdf_certificado_prep;
                        this.docu.estado_certificado_prep =this.documentacion[0].estado_certificado_prep;

                        this.docu.evi_certificado_tesvb =this.documentacion[0].evi_certificado_tesvb;
                        this.docu.comentario_certificado_tesvb =this.documentacion[0].comentario_certificado_tesvb;
                        this.docu.pdf_certificado_tesvb =this.documentacion[0].pdf_certificado_tesvb;
                        this.docu.estado_certificado_tesvb =this.documentacion[0].estado_certificado_tesvb;

                        this.docu.evi_constancia_ss =this.documentacion[0].evi_constancia_ss;
                        this.docu.comentario_constancia_ss =this.documentacion[0].comentario_constancia_ss ;
                        this.docu.pdf_constancia_ss =this.documentacion[0].pdf_constancia_ss;
                        this.docu.estado_constancia_ss =this.documentacion[0].estado_constancia_ss;

                        this.docu.evi_certificado_acred_ingles =this.documentacion[0].evi_certificado_acred_ingles;
                        this.docu.comentario_certificado_acred_ingles =this.documentacion[0].comentario_certificado_acred_ingles ;
                        this.docu.pdf_certificado_acred_ingles =this.documentacion[0].pdf_certificado_acred_ingles;
                        this.docu.estado_certificado_acred_ingles =this.documentacion[0].estado_certificado_acred_ingles;

                        this.docu.evi_reporte_result_egel =this.documentacion[0].evi_reporte_result_egel;
                        this.docu.comentario_reporte_result_egel =this.documentacion[0].comentario_reporte_result_egel ;
                        this.docu.pdf_reporte_result_egel =this.documentacion[0].pdf_reporte_result_egel;
                        this.docu.estado_reporte_result_egel =this.documentacion[0].estado_reporte_result_egel;


                        this.docu.id_opcion_titulacion =this.documentacion[0].id_opcion_titulacion;

                        this.docu.evi_opcion_titulacion =this.documentacion[0].evi_opcion_titulacion;
                        this.docu.comentario_opcion_titulacion =this.documentacion[0].comentario_opcion_titulacion ;
                        this.docu.pdf_opcion_titulacion =this.documentacion[0].pdf_opcion_titulacion;
                        this.docu.estado_opcion_titulacion =this.documentacion[0].estado_opcion_titulacion;

                        this.docu.evi_pago_titulo =this.documentacion[0].evi_pago_titulo;
                        this.docu.comentario_pago_titulo =this.documentacion[0].comentario_pago_titulo ;
                        this.docu.pdf_pago_titulo =this.documentacion[0].pdf_pago_titulo;
                        this.docu.estado_pago_titulo =this.documentacion[0].estado_pago_titulo;

                        this.docu.evi_pago_contancia =this.documentacion[0].evi_pago_contancia;
                        this.docu.comentario_pago_contancia =this.documentacion[0].comentario_pago_contancia ;
                        this.docu.pdf_pago_contancia =this.documentacion[0].pdf_pago_contancia;
                        this.docu.estado_pago_contancia =this.documentacion[0].estado_pago_contancia;

                        this.docu.evi_pago_derecho_ti =this.documentacion[0].evi_pago_derecho_ti;
                        this.docu.comentario_pago_derecho_ti =this.documentacion[0].comentario_pago_derecho_ti ;
                        this.docu.pdf_pago_derecho_ti =this.documentacion[0].pdf_pago_derecho_ti;
                        this.docu.estado_pago_derecho_ti =this.documentacion[0].estado_pago_derecho_ti;

                        this.docu.evi_pago_integrante_jurado =this.documentacion[0].evi_pago_integrante_jurado;
                        this.docu.comentario_pago_integrante_jurado =this.documentacion[0].comentario_pago_integrante_jurado ;
                        this.docu.pdf_pago_integrante_jurado =this.documentacion[0].pdf_pago_integrante_jurado;
                        this.docu.estado_pago_integrante_jurado =this.documentacion[0].estado_pago_integrante_jurado;

                        this.docu.evi_acta_residencia =this.documentacion[0].evi_acta_residencia;
                        this.docu.comentario_acta_residencia =this.documentacion[0].comentario_acta_residencia ;
                        this.docu.pdf_acta_residencia =this.documentacion[0].pdf_acta_residencia;
                        this.docu.estado_acta_residencia =this.documentacion[0].estado_acta_residencia;

                        this.docu.evi_pago_concepto_autenticacion =this.documentacion[0].evi_pago_concepto_autenticacion;
                        this.docu.comentario_pago_concepto_autenticacion =this.documentacion[0].comentario_pago_concepto_autenticacion ;
                        this.docu.pdf_pago_concepto_autenticacion =this.documentacion[0].pdf_pago_concepto_autenticacion;
                        this.docu.estado_pago_concepto_autenticacion =this.documentacion[0].estado_pago_concepto_autenticacion;

                        this.docu.correo_electronico =this.documentacion[0].correo_electronico;
                        this.docu.id_estado_enviado =this.documentacion[0].id_estado_enviado;


                    }
                    const opciones_titulacion = await axios.get('/titulacion/opciones_titulacion/{{ $id_alumno }}/');
                    this.opciones_titulacion = opciones_titulacion.data;
                    } finally {
                        cargaTerminada = true;
                        if (window.TesvbCarga) {
                            TesvbCarga.ocultar();
                        }
                    }
                },
                async abrir_guardar_correo(){
                    if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(this.correo_electronico)) {
                        const resultado= await axios.post('/titulacion/reg_correo_alumno/{{$id_alumno}}/'+this.correo_electronico);
                        this.Documentacion();
                        this.estado_guardar_correo=true;
                        swal({
                            position: "top",
                            type: "success",
                            title: "Registro exitoso",
                            showConfirmButton: false,
                            timer: 3500
                        });

                    } else {
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Ingresa un correo electronico",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                },
                async abrir_modificar_correo(){
                    if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(this.docu.correo_electronico)) {
                        const resultado= await axios.post('/titulacion/modificar_correo_alumno/'+this.docu.id_requisitos+'/'+this.docu.correo_electronico);
                        this.Documentacion();

                        swal({
                            position: "top",
                            type: "success",
                            title: "Modificación exitosa",
                            showConfirmButton: false,
                            timer: 3500
                        });

                    } else {
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Ingresa un correo electronico",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                },
                abrirModal_agregar_acta(){
                    this.abrirModalDocumento('modal_acta_reg', this.modificar_acta);
                },
                abrirModal_agregar_curp(){
                    this.abrirModalDocumento('modal_curp_reg', this.modificar_curp);
                },
                abrirModal_agregar_certificado_prepa(){
                    this.abrirModalDocumento('modal_certificado_prepa_reg', this.modificar_certificado_prepa);
                },
                abrirModal_agregar_tesvb(){
                    this.abrirModalDocumento('modal_certificado_tesvb_reg', this.modificar_certificado_tesvb);
                },
                abrirModal_agregar_constancia_ss(){
                    this.abrirModalDocumento('modal_constancia_ss_reg', this.modificar_constancia_ss);
                },
                abrirModal_agregar_certificado_ingles(){
                    this.abrirModalDocumento('modal_certificado_ingles_reg', this.modificar_certificado_ingles);
                },
                abrirModal_agregar_reporte_result_egel(){
                    this.abrirModalDocumento('modal_reporte_result_egel', this.modificar_reporte_result_egel);
                },
                abrirModal_agregar_pago_titulo(){
                    this.abrirModalDocumento('modal_pago_titulo', this.modificar_pago_titulo);
                },
                abrirModal_agregar_pago_contancia(){
                    this.abrirModalDocumento('modal_pago_contancia', this.modificar_pago_contancia);
                },
                abrirModal_agregar_pago_derecho_ti(){
                    this.abrirModalDocumento('modal_pago_derecho_ti', this.modificar_pago_derecho_ti);
                },
                abrirModal_agregar_pago_integrante_jurado(){
                    this.abrirModalDocumento('modal_pago_integrante_jurado', this.modificar_pago_integrante_jurado);
                },
                abrirModal_agregar_acta_residencia(){
                    this.abrirModalDocumento('modal_acta_residencia', this.modificar_acta_residencia);
                },
                abrirModal_pago_concepto_autenticacion(){
                    this.abrirModalDocumento('modal_pago_concepto_autenticacion', this.modificar_pago_concepto_autenticacion);
                },
                abrirModal_agregar_opciones_titulacion(){
                    this.abrirModalDocumento('modal_opcion_titulacion_reg', this.modificar_opcion_titulacion);
                },
                abrirModalDocumento(id, editando){
                    const modal = document.getElementById(id);
                    this.limpiarArchivos(modal);
                    this.editandoDocumento = editando;
                    PanelModal.abrir(modal, document.activeElement);
                },
                limpiarArchivos(contenedor){
                    contenedor.querySelectorAll('input[type="file"]').forEach(campo => {
                        campo.value = '';
                        PanelFormularios.limpiarCampo(campo);
                    });
                },
                abrirModalenviar(){
                    PanelModal.abrir('modal_enviar', document.activeElement);
                },
                abrirModalenviar_correciones(){
                    PanelModal.abrir('modal_enviar_correcciones', document.activeElement);
                },
                guardarDocumento(event, ruta, sufijo = ''){
                    const formulario = event.currentTarget;
                    const datos = new FormData(formulario);
                    datos.append('name', 'my-file');

                    return this.enviarRequisito(formulario,
                        '/titulacion/' + ruta + '/' + this.docu.id_requisitos + sufijo, datos, 'Documento guardado');
                },
                guardarOpcionTitulacion(event){
                    const opcion = this.docu.id_opcion_titulacion;
                    if (this.documentoOpcionTitulacion) {
                        return this.guardarDocumento(event, 'registrar_opcion_titulacion', '/' + opcion);
                    }

                    return this.enviarRequisito(event.currentTarget,
                        '/titulacion/reg_opc_ti_sin_doc/' + this.docu.id_requisitos + '/' + opcion,
                        undefined, 'Opción de titulación guardada');
                },
                guardar_enviar(event){
                    return this.enviarRequisito(event.currentTarget,
                        '/titulacion/guardar_enviar_doc_titulacion/' + this.docu.id_requisitos, undefined, 'Documentación enviada');
                },
                guardar_enviar_correcciones(event){
                    return this.enviarRequisito(event.currentTarget,
                        '/titulacion/enviar_doc_correcciones/' + this.docu.id_requisitos, this.docu, 'Correcciones enviadas');
                },
                async enviarRequisito(formulario, ruta, datos, mensaje){
                    if (this.guardandoRequisito || !PanelFormularios.validar(formulario)) {
                        return;
                    }
                    this.guardandoRequisito = true;

                    try {
                        await axios.post(ruta, datos);
                        PanelModal.cerrar(formulario.closest('[data-panel-modal]'));

                        const actualizado = await this.Documentacion().then(() => true, () => false);
                        if (actualizado) {
                            swal({ type: 'success', title: mensaje, showConfirmButton: false, timer: 3500 });
                        } else {
                            PanelFormularios.alerta('warning', mensaje, 'Recarga la pantalla para ver los cambios en tu expediente.');
                        }
                    } catch (error) {
                        PanelFormularios.fallo(formulario, {
                            status: error.response?.status,
                            responseJSON: error.response?.data,
                        });
                    } finally {
                        this.guardandoRequisito = false;
                    }
                },

            },
            //funciones para cuando se cargue la vista
            async created(){
                //disparar la funcion
                this.Documentacion();

            },

        })
    </script>

</div>
@endsection