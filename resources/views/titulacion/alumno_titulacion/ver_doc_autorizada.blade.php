@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app', ['vue' => true, 'axios' => true])
@section('content')
<div class="tw-pantalla">

    <main class="tw:w-full tw:lg:w-full tw:px-2">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <p>
                    <span class="fa fa-arrow-right"></span>
                    <a href="{{url("/titulacion/documentacion_requisitos_titulacion")}}">Enviar documentación de los requisitos de Titulación </a>
                    <span class="fa fa-chevron-right"></span>
                    <span>Documentación de Requisitos de Titulación Autorizada </span>

                </p>
                <br>
            </div>
        </div>

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <x-panel.encabezado titulo="Documentación de Requisitos de Titulación Autorizada No. Cuenta: {{ $alumno->cuenta }} Nombre del estudiante: {{ $alumno->nombre }} {{ $alumno->apaterno }} {{ $alumno->amaterno }}" :migas="['Titulación' => null]" />
            </div>
        </div>
        {{--
        <script src="https://cdnjs.cloudflare.com/ajax/libs/vue/1.0.18/vue.min.js"></script>
        <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
        --}}
        <div id="envio_doc" x-ignore>




            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Acta de nacimiento</h3><br>
                                <br/>

                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_acta_nac   }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Curp<br>
                                    <br/>
                                </h3>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_curp   }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Certificado de preparatoria <b class="tw:text-red-600 tw:dark:text-red-400">(Documento legalizado y escaneado por los dos lados)</b><br>
                                    <br/>
                                </h3>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_certificado_prep   }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Certificado del TESVB <b class="tw:text-red-600 tw:dark:text-red-400">(Documento escaneado por los dos lados)</b><br>
                                    <br/>
                                </h3>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_certificado_tesvb   }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Constancia de liberación del Servicio Social<br>
                                    <br/>
                                </h3>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_constancia_ss    }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <template v-if="veri_constancia_ingles == 2">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6">
                                <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                    <h3>Constancia de Acreditación del Idioma Ingles<br>
                                        <br/>
                                    </h3>
                                </div>
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>
                                        <a  target="_blank" href="/certificado_ingles/@{{ingles.pdf_certificado   }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                    </label>
                                </div>
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2 tw:text-left">
                                    <label>El departamento de Actividades Culturales y deportivas subió al sistema la Constancia de Acreditación del Idioma Ingles.</label>
                                </div>

                            </div>



                        </div>
                    </div>
                </div>
            </template>
            <template v-if="veri_constancia_ingles == 1">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6">
                                <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                    <h3>Constancia de Acreditación del Idioma Ingles<br>
                                        <br/>
                                    </h3>
                                </div>
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>
                                        <a  target="_blank" href="/titulacion/@{{docu.pdf_certificado_acred_ingles    }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <template v-if="veri_egel == 1">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6">
                                <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                    <h3>Reporte individual de resultados del EGEL (ceneval) <br>
                                        <br/>
                                    </h3>
                                </div>
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>
                                        <a  target="_blank" href="/titulacion/@{{docu.pdf_reporte_result_egel    }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h4>Opcion de titulación:<br>
                                    <br/>

                                    <template v-if="docu.id_opcion_titulacion   == 1">

                                        <b>I. Informe de residencia</b> <br>
                                        Caratula final de residencia <br>
                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 2">

                                        <b>II. Proyecto de Innovación</b> <br>
                                        Constancia de Viabilidad <br>

                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 3">

                                        <b>III. Proyecto de investigación</b> <br>
                                        Constancia de Viabilidad <br>


                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 4">
                                        <b>IV. Informe de Estancia</b> <br>
                                        Constancia de Viabilidad <br>

                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 5">

                                        <b>V. Tesis</b> <br>
                                        Constancia de Viabilidad <br>

                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 6">

                                        <b>VI. Tesina</b> <br>
                                        Constancia de Viabilidad <br>

                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 7">
                                        <b>VII. Otros : Ceneval</b> <br>
                                        Testimonio del examen EGEL<br>

                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 8">

                                        <b>VII. Otros : Examen por área del conocimiento</b> <br>
                                        No se necesita documento <br>

                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 9">
                                        <b>VII. Otros : Experiencia Profesional</b> <br>
                                        Constancia de Viabilidad <br>

                                    </template>
                                    <template v-if="docu.id_opcion_titulacion   == 10">

                                        <b>VII. Otros : Incubación de negocio</b> <br>
                                        Constancia de Viabilidad <br>


                                    </template>

                                </h4>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <template v-if="docu.id_opcion_titulacion   != 8 ">
                                    <label>
                                        <a  target="_blank" href="/titulacion/@{{docu.pdf_opcion_titulacion    }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                    </label>
                                </template>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <template v-if="veri_anterior_10 == 0">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6">
                                <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                    <h3>Acta de residencia profesional<br>
                                        <br/>
                                    </h3>
                                </div>
                                <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                    <label>
                                        <a  target="_blank" href="/titulacion/@{{docu.pdf_acta_residencia    }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                    </label>
                                </div>

                            </div>




                        </div>
                    </div>
                </div>
            </template>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Constancia de No Adeudo<br>
                                    <br/>
                                </h3>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_constancia_adeudo   }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Pago de registro de título profesional de licenciatura con timbre holograma<br>
                                    <br/>
                                </h3>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_pago_titulo    }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Pago de constancia de no adeudo<br>
                                    <br/>
                                </h3>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_pago_contancia    }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Pago de derecho de titulación<br>
                                    <br/>
                                </h3>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_pago_derecho_ti    }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
                                <h3>Pago de integrantes a jurado<br>
                                    <br/>
                                </h3>
                            </div>
                            <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
                                <label>
                                    <a  target="_blank" href="/titulacion/@{{docu.pdf_pago_integrante_jurado    }}" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><i class="fa fa-book em56" title="Ver PDF"></i></a>
                                </label>
                            </div>

                        </div>
                    </div>
                </div>
            </div>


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
                    respuestas:[],
                    veri_egel:[],
                    veri_anterior_10:[],

                    estado_guardar_correo:false,
                    estado_guardar_acta:false,
                    estado_guardar_curp:false,
                    estado_guardar_certificado_prepa:false,
                    estado_guardar_certificado_tesvb:false,
                    estado_guardar_constancia_ss:false,
                    estado_guardar_certificado_ingles:false,
                    estado_guardar_opcion_titulacion:false,
                    estado_enviar:false,



                    correo_electronico:"",
                    estadoguardar:false,

                    docu:{
                        id_requisitos:0,
                        id_alumno :0,

                        evi_acta_nac:0,
                        comentario_acta_nac:"",
                        pdf_acta_nac:"",
                        estado_acta_nac :0,
                        cal_acta_nac :0,

                        evi_curp:0,
                        comentario_curp:"",
                        pdf_curp:"",
                        estado_curp :0,
                        cal_curp :0,

                        evi_certificado_prep:0,
                        comentario_certificado_prep:"",
                        pdf_certificado_prep:"",
                        estado_certificado_prep :0,
                        cal_certificado_prep :0,

                        evi_certificado_tesvb:0,
                        comentario_certificado_tesvb:"",
                        pdf_certificado_tesvb:"",
                        estado_certificado_tesvb :0,
                        cal_certificado_tesvb :0,

                        evi_constancia_ss:0,
                        comentario_constancia_ss:"",
                        pdf_constancia_ss:"",
                        estado_constancia_ss :0,
                        cal_constancia_ss:0,

                        evi_certificado_acred_ingles:0,
                        comentario_certificado_acred_ingles:"",
                        pdf_certificado_acred_ingles:"",
                        estado_certificado_acred_ingles :0,
                        cal_certificado_acred_ingles:0,

                        evi_reporte_result_egel:0,
                        comentario_reporte_result_egel:"",
                        pdf_reporte_result_egel:"",
                        estado_reporte_result_egel:0,
                        cal_reporte_result_egel:0,

                        id_opcion_titulacion:0,


                        evi_opcion_titulacion:0,
                        comentario_opcion_titulacion:"",
                        pdf_opcion_titulacion:"",
                        estado_opcion_titulacion :0,
                        cal_opcion_titulacion:0,

                        evi_constancia_adeudo:0,
                        comentario_constancia_adeudo:"",
                        pdf_constancia_adeudo:"",
                        estado_constancia_adeudo :0,

                        evi_pago_titulo:0,
                        comentario_pago_titulo:"",
                        pdf_pago_titulo:"",
                        estado_pago_titulo:0,
                        cal_pago_titulo:0,

                        evi_pago_contancia:0,
                        comentario_pago_contancia:"",
                        pdf_pago_contancia:"",
                        estado_pago_contancia:0,
                        cal_pago_contancia:0,

                        evi_pago_derecho_ti:0,
                        comentario_pago_derecho_ti:"",
                        pdf_pago_derecho_ti:"",
                        estado_pago_derecho_ti:0,
                        cal_pago_derecho_ti:0,

                        evi_pago_integrante_jurado:0,
                        comentario_pago_integrante_jurado:"",
                        pdf_pago_integrante_jurado:"",
                        estado_pago_integrante_jurado:0,
                        cal_pago_integrante_jurado:0,

                        evi_acta_residencia:0,
                        comentario_acta_residencia:"",
                        pdf_acta_residencia:"",
                        estado_acta_residencia:0,
                        cal_acta_residencia:0,

                        correo_electronico:"",
                        id_estado_enviado:0,


                    },
                    ingles:{
                        id_certificado_acreditacion:0,
                        pdf_certificado:"",
                        id_alumno:0,
                        estado_cert:0,
                    },

                    modal_validar_1:0,
                    modal_validar_2:0,
                    modal_validar_3:0,
                    modal_validar_4:0,
                    modal_validar_5:0,
                    modal_validar_6:0,
                    modal_validar_7:0,

                    titulo_cons_adeudo:"",
                    estado_guardar_cons_adeudo:false,
                    modificar_constancia_adeudo:false,
                    modal_cons_adeudo:0,
                    modal_enviar_correcciones:0,
                    guarda_envio_correccion:false,
                    modal_enviar_aceptacion:0,

                    file:'',





                }
            },
            methods: {
                //meetodo para mostrar tabla
                async Documentacion() {
                    //llamar datos al controlador
                    swal({
                        title:"",
                        text:"Cargando...",
                        buttons: false,
                        closeOnClickOutside: false,
                        timer: 5000,
                        //icon: "success"
                    });
                    const contar = await axios.get('/titulacion/estado_actual_fecha/{{$id_alumno}}');
                    this.fecha_activa = contar.data;
                    const respuestas = await axios.get('/ambiental/respuestas/');
                    this.respuestas = respuestas.data;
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
                        this.docu.cal_acta_nac =this.documentacion[0].cal_acta_nac;

                        this.docu.evi_curp =this.documentacion[0].evi_curp;
                        this.docu.comentario_curp =this.documentacion[0].comentario_curp;
                        this.docu.pdf_curp =this.documentacion[0].pdf_curp;
                        this.docu.estado_curp =this.documentacion[0].estado_curp;
                        this.docu.cal_curp =this.documentacion[0].cal_curp;

                        this.docu.evi_certificado_prep =this.documentacion[0].evi_certificado_prep;
                        this.docu.comentario_certificado_prep =this.documentacion[0].comentario_certificado_prep;
                        this.docu.pdf_certificado_prep =this.documentacion[0].pdf_certificado_prep;
                        this.docu.estado_certificado_prep =this.documentacion[0].estado_certificado_prep;
                        this.docu.cal_certificado_prep =this.documentacion[0].cal_certificado_prep;

                        this.docu.evi_certificado_tesvb =this.documentacion[0].evi_certificado_tesvb;
                        this.docu.comentario_certificado_tesvb =this.documentacion[0].comentario_certificado_tesvb;
                        this.docu.pdf_certificado_tesvb =this.documentacion[0].pdf_certificado_tesvb;
                        this.docu.estado_certificado_tesvb =this.documentacion[0].estado_certificado_tesvb;
                        this.docu.cal_certificado_tesvb =this.documentacion[0].cal_certificado_tesvb;

                        this.docu.evi_constancia_ss =this.documentacion[0].evi_constancia_ss;
                        this.docu.comentario_constancia_ss =this.documentacion[0].comentario_constancia_ss ;
                        this.docu.pdf_constancia_ss =this.documentacion[0].pdf_constancia_ss;
                        this.docu.estado_constancia_ss =this.documentacion[0].estado_constancia_ss;
                        this.docu.cal_constancia_ss =this.documentacion[0].cal_constancia_ss;

                        this.docu.evi_certificado_acred_ingles =this.documentacion[0].evi_certificado_acred_ingles;
                        this.docu.comentario_certificado_acred_ingles =this.documentacion[0].comentario_certificado_acred_ingles ;
                        this.docu.pdf_certificado_acred_ingles =this.documentacion[0].pdf_certificado_acred_ingles;
                        this.docu.estado_certificado_acred_ingles =this.documentacion[0].estado_certificado_acred_ingles;
                        this.docu.cal_certificado_acred_ingles =this.documentacion[0].cal_certificado_acred_ingles;

                        this.docu.evi_reporte_result_egel =this.documentacion[0].evi_reporte_result_egel;
                        this.docu.comentario_reporte_result_egel =this.documentacion[0].comentario_reporte_result_egel ;
                        this.docu.pdf_reporte_result_egel =this.documentacion[0].pdf_reporte_result_egel;
                        this.docu.estado_reporte_result_egel =this.documentacion[0].estado_reporte_result_egel;
                        this.docu.cal_reporte_result_egel =this.documentacion[0].cal_reporte_result_egel;

                        this.docu.id_opcion_titulacion =this.documentacion[0].id_opcion_titulacion;

                        this.docu.evi_opcion_titulacion =this.documentacion[0].evi_opcion_titulacion;
                        this.docu.comentario_opcion_titulacion =this.documentacion[0].comentario_opcion_titulacion ;
                        this.docu.pdf_opcion_titulacion =this.documentacion[0].pdf_opcion_titulacion;
                        this.docu.estado_opcion_titulacion =this.documentacion[0].estado_opcion_titulacion;
                        this.docu.cal_opcion_titulacion =this.documentacion[0].cal_opcion_titulacion;

                        this.docu.evi_constancia_adeudo =this.documentacion[0].evi_constancia_adeudo;
                        this.docu.comentario_constancia_adeudo =this.documentacion[0].comentario_constancia_adeudo ;
                        this.docu.pdf_constancia_adeudo =this.documentacion[0].pdf_constancia_adeudo;
                        this.docu.estado_constancia_adeudo =this.documentacion[0].estado_constancia_adeudo;

                        this.docu.evi_pago_titulo =this.documentacion[0].evi_pago_titulo;
                        this.docu.comentario_pago_titulo =this.documentacion[0].comentario_pago_titulo ;
                        this.docu.pdf_pago_titulo =this.documentacion[0].pdf_pago_titulo;
                        this.docu.estado_pago_titulo =this.documentacion[0].estado_pago_titulo;
                        this.docu.cal_pago_titulo =this.documentacion[0].cal_pago_titulo;

                        this.docu.evi_pago_contancia =this.documentacion[0].evi_pago_contancia;
                        this.docu.comentario_pago_contancia =this.documentacion[0].comentario_pago_contancia ;
                        this.docu.pdf_pago_contancia =this.documentacion[0].pdf_pago_contancia;
                        this.docu.estado_pago_contancia =this.documentacion[0].estado_pago_contancia;
                        this.docu.cal_pago_contancia =this.documentacion[0].cal_pago_contancia;

                        this.docu.evi_pago_derecho_ti =this.documentacion[0].evi_pago_derecho_ti;
                        this.docu.comentario_pago_derecho_ti =this.documentacion[0].comentario_pago_derecho_ti ;
                        this.docu.pdf_pago_derecho_ti =this.documentacion[0].pdf_pago_derecho_ti;
                        this.docu.estado_pago_derecho_ti =this.documentacion[0].estado_pago_derecho_ti;
                        this.docu.cal_pago_derecho_ti =this.documentacion[0].cal_pago_derecho_ti;

                        this.docu.evi_pago_integrante_jurado =this.documentacion[0].evi_pago_integrante_jurado;
                        this.docu.comentario_pago_integrante_jurado =this.documentacion[0].comentario_pago_integrante_jurado ;
                        this.docu.pdf_pago_integrante_jurado =this.documentacion[0].pdf_pago_integrante_jurado;
                        this.docu.estado_pago_integrante_jurado =this.documentacion[0].estado_pago_integrante_jurado;
                        this.docu.cal_pago_integrante_jurado =this.documentacion[0].cal_pago_integrante_jurado;

                        this.docu.evi_acta_residencia =this.documentacion[0].evi_acta_residencia;
                        this.docu.comentario_acta_residencia =this.documentacion[0].comentario_acta_residencia ;
                        this.docu.pdf_acta_residencia =this.documentacion[0].pdf_acta_residencia;
                        this.docu.estado_acta_residencia =this.documentacion[0].estado_acta_residencia;
                        this.docu.cal_acta_residencia =this.documentacion[0].cal_acta_residencia;



                        this.docu.correo_electronico =this.documentacion[0].correo_electronico;
                        this.docu.id_estado_enviado =this.documentacion[0].id_estado_enviado;



                    }
                    const opciones_titulacion = await axios.get('/titulacion/opciones_titulacion/{{ $id_alumno }}/');
                    this.opciones_titulacion = opciones_titulacion.data;
                },

            },
            //funciones para cuando se cargue la vista
            async created(){
                //disparar la funcion
                this.Documentacion();

            },

        })
    </script>
    <style>
        .mostrar{
            display: list-item;
            opacity: 1;
            background: rgba(44,38,75,0.849);
        }
    </style>

</div>
@endsection