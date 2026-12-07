<x-panel.alerta tipo="advertencia" class="tw:mb-4">
    Hacer las modificaciones que se te muestra en los comentarios de cada documento.
</x-panel.alerta>

<x-panel.tabla id="tabla_envio">
                <thead>
                <tr>

                    <th>Módulo</th>
                    <th>Requerimiento</th>
                    <th>Requiere evidencia</th>
                    <th>Acción</th>
                    <th>Mostrar evidencia</th>
                    <th>Comentario de modificación</th>
                </tr>
                </thead>
                <tbody>
                <template v-if="documentacion[0].solic_estado_acc_m1  == 2">
                <tr>

                    <td>Modulo 1</td>
                    <td>a) El estado de las acciones de las revisiones por la dirección previas.</td>
                    <td>SI </td>
                    <template v-if="documentacion[0].estado_estado_acc_m1 == 1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
{{--
                        <td><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_estado_acc_m1  }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:disabled:bg-green-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Ver PDF</a></td>
                        --}}
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                    </template>
                    <template v-if="documentacion[0].estado_estado_acc_m1 == 2">
                    <td ><button v-if="documentacion[0].pdf_estado_acc_m1 != ''" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_pri=true , abrirModal_pri();" >Modificar</button></td>

                        <td><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_estado_acc_m1  }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_estado_acc_m1 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_cuestion_ambas_per_m2 == 2 ||
                             documentacion[0].solic_necesidades_espectativas_m2 == 2 ||
                             documentacion[0].solic_aspecto_ambiental_m2 == 2 ||
                             documentacion[0].solic_riesgo_oportu_m2 == 2">
                <tr>

                    <td>Modulo 2</td>
                    <td colspan="4">b)Los cambios en </td>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_cuestion_ambas_per_m2  == 2">
                <tr>

                    <td></td>
                    <td>1) Las cuestiones externas e internas que sean pertinentes al sistema  de gestión ambiental.</td>
                    <td v-if="documentacion[0].evi_cuestion_ambas_per_m2  == 1">SI</td>
                    <td v-if="documentacion[0].evi_cuestion_ambas_per_m2  == 2">NO</td>
                  <template v-if="documentacion[0].estado_cuestion_ambas_per_m2 == 1">
                      <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                      <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                      <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>

                  </template>
                    <template v-if="documentacion[0].estado_cuestion_ambas_per_m2 ==2">

                    <td v-if="documentacion[0].evi_cuestion_ambas_per_m2  == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_segundo=true , abrirModal_cuestion_ambas_per_m2(documentacion);" >Modificar</button></td>

                        <td v-if="documentacion[0].evi_cuestion_ambas_per_m2  == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_cuestion_ambas_per_m2   }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                    <td v-if="documentacion[0].evi_cuestion_ambas_per_m2  == 2"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_segundo=true , abrirModal_cuestion_ambas_per_m2(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_cuestion_ambas_per_m2  == 2"></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_cuestion_ambas_per_m2 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_necesidades_espectativas_m2  == 2">
                <tr>

                    <td></td>
                    <td>2) Las necesidades y expectativas de las partes interesadas incluido los requisitos legales y otros requisitos.</td>
                    <td v-if="documentacion[0].evi_necesidades_espectativas_m2  == 1">SI</td>
                    <td v-if="documentacion[0].evi_necesidades_espectativas_m2  == 2">NO</td>
                    <template v-if="documentacion[0].estado_necesidades_espectativas_m2 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>

                    </template>
                    <template v-if="documentacion[0].estado_necesidades_espectativas_m2 ==2">
                    <td v-if="documentacion[0].evi_necesidades_espectativas_m2  == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_tercero=true , abrirModal_necesidades_espectativas_m2(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_necesidades_espectativas_m2  == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_necesidades_espectativas_m2   }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                    <td v-if="documentacion[0].evi_necesidades_espectativas_m2  == 2"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_tercero=true , abrirModal_necesidades_espectativas_m2(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_necesidades_espectativas_m2  == 2"></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_necesidades_espectativas_m2 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_aspecto_ambiental_m2  == 2">
                <tr>

                    <td></td>
                    <td>3) Sus  aspectos ambientales significativos.</td>
                    <td v-if="documentacion[0].evi_aspecto_ambiental_m2  == 1">SI</td>
                    <template v-if="documentacion[0].estado_aspecto_ambiental_m2 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>

                    </template>
                    <template v-if="documentacion[0].estado_aspecto_ambiental_m2 ==2">
                    <td v-if="documentacion[0].evi_aspecto_ambiental_m2  == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_cuarto=true , abrirModal_aspecto_ambiental_m2(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_aspecto_ambiental_m2  == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_aspecto_ambiental_m2   }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_aspecto_ambiental_m2 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_riesgo_oportu_m2  == 2">
                <tr>

                    <td></td>
                    <td>4) Los riesgos y oportunidades.</td>

                    <td v-if="documentacion[0].evi_riesgo_oportu_m2  == 1">SI</td>
                    <template v-if="documentacion[0].estado_riesgo_oportu_m2 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>

                    </template>
                    <template v-if="documentacion[0].estado_riesgo_oportu_m2 ==2">
                       <td v-if="documentacion[0].evi_riesgo_oportu_m2  == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_quinto=true , abrirModal_riesgo_oportu_m2(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_riesgo_oportu_m2  == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_riesgo_oportu_m2   }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_riesgo_oportu_m2 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_grado_objetivo_m3  == 2 ||
                            documentacion[0].solic_programa_gestion_m3 == 2
                            ">
                <tr>

                    <td>Modulo 3</td>
                    <td colspan="4">c) El grado en el que se han logrado los objetivos ambientales.</td>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_grado_objetivo_m3  == 2">
                <tr>

                    <td></td>
                    <td>1.- Objetivos Ambientales del S. G. A.</td>
                    <td v-if="documentacion[0].evi_grado_objetivo_m3  == 1">SI</td>
                    <template v-if="documentacion[0].estado_grado_objetivo_m3 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>

                    </template>
                    <template v-if="documentacion[0].estado_grado_objetivo_m3 ==2">
                    <td v-if="documentacion[0].evi_grado_objetivo_m3  == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_sexto=true , abrirModal_grado_objetivo_m3(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_grado_objetivo_m3  == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_grado_objetivo_m3    }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_grado_objetivo_m3 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_programa_gestion_m3  == 2">
                <tr>

                    <td></td>
                    <td>2.-Programa de Gestión Ambiental.</td>

                    <td v-if="documentacion[0].evi_programa_gestion_m3  == 1">SI</td>
                    <template v-if="documentacion[0].estado_programa_gestion_m3 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>

                    </template>
                    <template v-if="documentacion[0].estado_programa_gestion_m3 ==2">
                    <td v-if="documentacion[0].evi_programa_gestion_m3  == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_septimo=true , abrirModal_programa_gestion_m3(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_programa_gestion_m3  == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_programa_gestion_m3    }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_programa_gestion_m3 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_noconformid_correctivas_m4  == 2 ||
                            documentacion[0].solic_resu_seg_med_m4  == 2 ||
                             documentacion[0].solic_cumplimiento_req_m4  == 2 ||
                              documentacion[0].solic_resultado_audi_m4  == 2
                             ">
                <tr>

                    <td>Modulo 4</td>
                    <td colspan="4">d) La información sobre el desempeño ambiental de la organización , incluidas las tendencias relativas a:</td>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_noconformid_correctivas_m4  == 2 ">
                <tr>

                    <td></td>
                    <td>1) No conformidades y acciones correctivas.</td>
                    <td v-if="documentacion[0].evi_noconformid_correctivas_m4  == 1">SI</td>
                    <template v-if="documentacion[0].estado_noconformid_correctivas_m4 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>

                    </template>
                    <template v-if="documentacion[0].estado_noconformid_correctivas_m4 ==2">
                    <td v-if="documentacion[0].evi_noconformid_correctivas_m4  == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_octavo=true , abrirModal_noconformid_correctivas_m4(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_noconformid_correctivas_m4  == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_noconformid_correctivas_m4    }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_noconformid_correctivas_m4 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_resu_seg_med_m4  == 2 ">
                <tr>

                    <td></td>
                    <td>2) Resultados de seguimiento y medición.</td>
                    <td v-if="documentacion[0].evi_resu_seg_med_m4   == 1">SI</td>
                    <template v-if="documentacion[0].estado_resu_seg_med_m4 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                    </template>
                    <template v-if="documentacion[0].estado_resu_seg_med_m4 ==2">
                    <td v-if="documentacion[0].evi_resu_seg_med_m4   == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_noveno=true , abrirModal_resu_seg_med_m4(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_resu_seg_med_m4   == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_resu_seg_med_m4    }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_resu_seg_med_m4 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_cumplimiento_req_m4  == 2 ">
                <tr>

                    <td></td>
                    <td>3) Cumplimiento de los requisitos legales y otros requisitos.</td>

                    <td v-if="documentacion[0].evi_cumplimiento_req_m4   == 1">SI</td>
                    <template v-if="documentacion[0].estado_cumplimiento_req_m4 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                    </template>
                    <template v-if="documentacion[0].estado_cumplimiento_req_m4 ==2">
                    <td v-if="documentacion[0].evi_cumplimiento_req_m4   == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_decimo=true , abrirModal_cumplimiento_req_m4(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_cumplimiento_req_m4   == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_cumplimiento_req_m4    }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_cumplimiento_req_m4 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_resultado_audi_m4  == 2">
                <tr>

                    <td></td>
                    <td>4) Resultado de las auditorías.</td>
                    <td v-if="documentacion[0].evi_resultado_audi_m4   == 1">SI</td>
                    <template v-if="documentacion[0].estado_resultado_audi_m4 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                    </template>
                    <template v-if="documentacion[0].estado_resultado_audi_m4 ==2">
                    <td v-if="documentacion[0].evi_resultado_audi_m4   == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_onceavo=true , abrirModal_resultado_audi_m4(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_resultado_audi_m4   == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_resultado_audi_m4    }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_resultado_audi_m4 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_adecuacion_recurso_m5  == 2">
                <tr>

                    <td>Modulo 5</td>
                    <td>e) Adecuación de los recursos.</td>


                    <td v-if="documentacion[0].evi_adecuacion_recurso_m5  == 1">SI</td>
                    <td v-if="documentacion[0].evi_adecuacion_recurso_m5  == 2">NO</td>
                    <template v-if="documentacion[0].estado_adecuacion_recurso_m5 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                    </template>
                    <template v-if="documentacion[0].estado_adecuacion_recurso_m5 ==2">
                    <td v-if="documentacion[0].evi_adecuacion_recurso_m5  == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_doceavo=true , abrirModal_adecuacion_recurso_m5(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_adecuacion_recurso_m5  == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_adecuacion_recurso_m5   }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                    <td v-if="documentacion[0].evi_adecuacion_recurso_m5  == 2"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_doceavo=true , abrirModal_adecuacion_recurso_m5(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_adecuacion_recurso_m5  == 2"></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_adecuacion_recurso_m5 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_comunicacion_pertinente_m6  == 2">
                <tr>

                    <td>Modulo 6</td>
                    <td>f) Las comunicaciones pertinentes de las partes interesadas, incluidas las quejas.</td>
                    <td v-if="documentacion[0].evi_comunicacion_pertinente_m6   == 1">SI</td>
                    <template v-if="documentacion[0].estado_comunicacion_pertinente_m6 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                    </template>
                    <template v-if="documentacion[0].estado_comunicacion_pertinente_m6 ==2">
                    <td v-if="documentacion[0].evi_comunicacion_pertinente_m6   == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_terceavo=true , abrirModal_comunicacion_pertinente_m6(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_comunicacion_pertinente_m6   == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_comunicacion_pertinente_m6    }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_comunicacion_pertinente_m6 }}</td>
                    </template>
                </tr>
                </template>
                <template v-if="documentacion[0].solic_oportunidades_mejora_m7  == 2">
                <tr>

                    <td>Modulo 7</td>
                    <td>g) Las oportunidades de mejora continua.</td>
                    <td v-if="documentacion[0].evi_oportunidades_mejora_m7  == 1">SI</td>
                    <td v-if="documentacion[0].evi_oportunidades_mejora_m7  == 2">NO</td>
                    <template v-if="documentacion[0].estado_oportunidades_mejora_m7 ==1">
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                        <td class="tw:text-red-600 tw:dark:text-red-400" >Autorizado</td>
                    </template>
                    <template v-if="documentacion[0].estado_oportunidades_mejora_m7 ==2">
                    <td v-if="documentacion[0].evi_oportunidades_mejora_m7  == 1"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_cuartoceavo=true , abrirModal_oportunidades_mejora_m7(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_oportunidades_mejora_m7  == 1"><a  target="_blank" href="/sub_vinculacion/@{{documentacion[0].pdf_oportunidades_mejora_m7   }}" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm">Ver PDF</a></td>
                    <td v-if="documentacion[0].evi_oportunidades_mejora_m7  == 2"><button  class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:disabled:bg-amber-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" v-on:click="modificarse_cuartoceavo=true , abrirModal_oportunidades_mejora_m7(documentacion);" >Modificar</button></td>
                    <td v-if="documentacion[0].evi_oportunidades_mejora_m7  == 2"></td>
                        <td style="color: #0e90d2">@{{ documentacion[0].comentario_oportunidades_mejora_m7 }}</td>
                    </template>
                </tr>
                </template>
                </tbody>
</x-panel.tabla>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:px-2">
        <button  class="tw:w-full tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" v-on:click="abrirModalenviar_modficiacion(documentacion);" >Enviar Documentación</button>
    </div>
</div>
