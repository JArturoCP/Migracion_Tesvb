
<div class="modal fade tw-modal-compat" id="modalgraficas" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-panel-modal hidden>
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-brand-200 tw:bg-brand-50 tw:text-brand-700">
                <h4 class="modal-title tw:font-semibold tw:w-10/12 tw:px-2">Estadísticas</h4>
                @if(\Illuminate\Support\Facades\Session::get('PuestoTutorias')=='coordinadorgeneral')
                    <button target="_blank" v-if="inst==false" @click="reporte('ReporteCarrera')" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:text-white tw:bg-red-600 tw:shadow-theme-xs tw:hover:bg-red-700 tw:ml-[8.3333%] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" ><i class="fas fa-file-pdf"></i></button>
                    <button target="_blank" v-if="inst==true" @click="reporte('ReporteInstitucional')" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:text-white tw:bg-red-600 tw:shadow-theme-xs tw:hover:bg-red-700 tw:ml-[8.3333%] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" ><i class="fas fa-file-pdf"></i></button>
                 @elseif (\Illuminate\Support\Facades\Session::get('PuestoTutorias')=='desarrollo')
                    <button target="_blank" v-if="inst==false" @click="DatosReporte()" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:text-white tw:bg-red-600 tw:shadow-theme-xs tw:hover:bg-red-700 tw:ml-[8.3333%] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" ><i class="fas fa-file-pdf"></i></button>
                    <button target="_blank" v-if="inst==true" @click="DatosReporte()" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:text-white tw:bg-red-600 tw:shadow-theme-xs tw:hover:bg-red-700 tw:ml-[8.3333%] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" ><i class="fas fa-file-pdf"></i></button>
                @endif
                    <button type="button col-1" class="tw:text-2xl tw:leading-none tw:text-gray-400 tw:hover:text-gray-700" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="">
                <div class="tw:w-full tw:px-2">
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:text-center"><div class="graf tw:w-4/12 tw:ml-[33.3333%] tw:px-2" id="genero1"></div>
                        <div class="tw:w-5/12 tw:ml-[33.3333%] tw:px-2" v-if="carrerag==true">
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                <tbody>
                                <tr>
                                    <td style="background: darkseagreen">@{{ this.generocarrera[0].name }}</td>
                                    <td>@{{ this.generocarrera[0].total }}</td>
                                </tr>
                                <tr>
                                    <td style="background: darkseagreen">@{{  this.generocarrera[1].name }}</td>
                                    <td>@{{  this.generocarrera[1].total }}</td>
                                </tr>
                                </tbody>
                            </table>
</div>
                            <br>
                        </div>
                        <div class="tw:w-5/12 tw:ml-[33.3333%] tw:px-2"  v-if="inst==true">
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                <tbody>
                                <tr>
                                    <td style="background: darkseagreen">@{{ this.generocarrera[0].name }}</td>
                                    <td>@{{ this.generocarrera[0].total }}</td>
                                </tr>
                                <tr>
                                    <td style="background: darkseagreen">@{{ this.generocarrera[1].name }}</td>
                                    <td>@{{ this.generocarrera[1].total }}</td>
                                </tr>
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pl-6">
                        <div class="tw:w-full tw:px-2">
                            <div class="tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                <a class="active tw-pestana" id="v-pills-general-tab" data-toggle="pill"
                                   href="#v-pills-general" role="tab" aria-controls="v-pills-general" aria-selected="true">Datos Generales</a>
                                <a class="tw-pestana" id="v-pills-antecedentes-tab" data-toggle="pill"
                                   href="#v-pills-antecedentes" role="tab" aria-controls="v-pills-antecedentes" aria-selected="false">Antecedentes Acádemicos</a>
                                <a class="tw-pestana" id="v-pills-familiares-tab" data-toggle="pill"
                                   href="#v-pills-familiares" role="tab" aria-controls="v-pills-familiares" aria-selected="false">Datos Familiares</a>
                                <a class="tw-pestana" id="v-pills-habitos-tab" data-toggle="pill"
                                   href="#v-pills-habitos" role="tab" aria-controls="v-pills-habitos" aria-selected="false">Hábitos de Estudio</a>
                                <a class="tw-pestana" id="v-pills-formacion-tab" data-toggle="pill"
                                   href="#v-pills-formacion" role="tab" aria-controls="v-pills-formacion" aria-selected="false">Formación Integral/Salud</a>
                                <a class="tw-pestana" id="v-pills-area-tab" data-toggle="pill"
                                   href="#v-pills-area" role="tab" aria-controls="v-pills-area" aria-selected="false">Área Psicopedagógica</a>
                            </div>
                        </div>
                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id='cont-preg'>
                        <div class="tw:w-full tw:px-2">
                            <div class="tab-content tw:text-justify" id="v-pills-tabContent">
                                <div class="tab-pane fade show active" id="v-pills-general" role="tabpanel" aria-labelledby="v-pills-general-tab">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-6">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Estado civil</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="ecg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="ecf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="ecm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Nivel socioeconómico</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="neg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="nef"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="nem"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Trabaja</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="trag"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="traf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="tram"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Estado académico</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="eag"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="eaf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="eam"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Beca</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="bg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="bf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="bm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Tipo de beca</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graftb tw:w-4/12 tw:px-2" id="tbg"></div>
                                                        <div class="graftb tw:w-4/12 tw:px-2" id="tbf"></div>
                                                        <div class="graftb tw:w-4/12 tw:px-2" id="tbm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Número de hijos</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="hg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="hf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="hm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="v-pills-antecedentes" role="tabpanel" aria-labelledby="v-pills-antecedentes-tab">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-6">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">¿Te gusta el programa educativo elegido?</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="gg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="gf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="gm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">¿Te motiva tu familia en tus estudios?</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="esg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="esf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="esm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">¿Otro programa iniciado?</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="og"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="of"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="om"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Tipo de bachillerato</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="bag"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="baf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="bam"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="v-pills-familiares" role="tabpanel" aria-labelledby="v-pills-familiares-tab">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-6">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Actualmente viven con</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graftb tw:w-4/12 tw:px-2" id="vg"></div>
                                                        <div class="graftb tw:w-4/12 tw:px-2" id="vf"></div>
                                                        <div class="graftb tw:w-4/12 tw:px-2" id="vm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Pertenecen a etnia indígena</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="etg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="etf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="etm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Hablan lengua indígena</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="hag"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="haf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="ham"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Unión familiar</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="ug"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="uf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="um"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="v-pills-habitos" role="tabpanel" aria-labelledby="v-pills-habitos-tab">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-6">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Tiempo dedicado a estudiar</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graftb tw:w-4/12 tw:px-2" id="tg"></div>
                                                        <div class="graftb tw:w-4/12 tw:px-2" id="tf"></div>
                                                        <div class="graftb tw:w-4/12 tw:px-2" id="tm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="v-pills-formacion" role="tabpanel" aria-labelledby="v-pills-formacion-tab">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-6">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Practican deporte</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="pdg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="pdf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="pdm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Practican alguna actividad artística</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="ag"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="af"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="am"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Participación en actividades culturales o sociales</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="csg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="csf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="csm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Padecen enfermedad crónica</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="enfcg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="enfcf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="enfcm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Padres que padecen enfermedad crónica</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="penfcg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="penfcf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="penfcm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Han tenido una cirugía</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="opeg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="opef"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="opem"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Padecen enfermedad visual</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="visg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="visf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="vism"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Usan lentes</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="lg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="lf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="lm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Toman medicamento controlado</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="meg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="mef"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="mem"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="v-pills-area" role="tabpanel" aria-labelledby="v-pills-area-tab">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-6">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Trabajo en equipo</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="trg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="trf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="trm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Rendimiento escolar</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="reng"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="renf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="renm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Conocimientos en cómputo</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="comg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="comf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="comm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Comprensión y retención en clase</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="retg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="retf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="retm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Preparación de examenes</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="exag"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="exaf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="exam"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Concentración durante el estudio</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="cong"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="conf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="conm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Búsqueda bibliográfica</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="bbg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="bbf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="bbm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Dominio del idioma inglés</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="oig"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="oif"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="oim"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2"><h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:text-center tw:font-semibold">Solución de problemas y aprendizaje de las matemáticas</h5></div>
                                                    </div>
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                        <div class="graf tw:w-4/12 tw:px-2" id="matg"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="matf"></div>
                                                        <div class="graf tw:w-4/12 tw:px-2" id="matm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

