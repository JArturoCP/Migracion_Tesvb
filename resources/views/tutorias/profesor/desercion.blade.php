@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:w-full" id="ind" x-ignore>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-show="menugrupos==true">
            <div class="tw:w-full tw:px-2">
                <div align="center">
                    <h3>Probabilidad de Deserción</h3>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-3/12 tw:px-2" v-for="grupo in grupos">
                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4 tw:text-center tw:font-semibold"> @{{ grupo.nombre }}</div>
                            <div class="tw:p-5 tw:sm:p-6 tw:text-center">
                                <h5 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">Generación @{{ grupo.generacion }}</h5>
                                <p class="card-text">Grupo @{{ grupo.grupo }}</p>
                                <a href="#?" @click="getlista(grupo)" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Ver</a>
                            </div>
                        </div>
                        <br>
                    </div>
                </div>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-show="menu==true">
            <div class="tw:w-full tw:px-2">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:pb-4 tw:px-2">
                        <i class="fas fa-chevron-left h5"></i>
                        <a href="{{url('/tutorias/desercion')}}" class="h6 tw:font-semibold tw:pb-1">{{\Illuminate\Support\Facades\Session::get('tutor')>1?'Regresar':'Regresar'}}</a>
                    </div>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:px-2">
                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4">
                                    <div align="center">
                                        <div class="tw:w-9/12 tw:text-center tw:font-semibold tw:px-2">@{{ carrera }}</div>
                                    </div>
                                    <div align="center"><div class="tw:w-9/12 tw:text-center tw:px-2">@{{ gen }}</div></div>
                                </div>
                                <div class="tw:p-5 tw:sm:p-6" v-if="(lista==true && datos.length>0)">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pb-4">
                                                <div class="tw:w-6/12 tw:px-2">
                                                    <form id="search">
                                                        <div class="tw:flex tw:w-full tw:items-stretch">
                                                            <div class="tw:flex">
                                                                <span class="tw:inline-flex tw:h-full tw:items-center tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-3 tw:text-sm tw:text-gray-600 tw:dark:text-gray-400" id="inputGroupPrepend3"><i class="fas fa-search"></i></span>
                                                            </div>
                                                            <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="query" v-model="searchQuery" placeholder="Buscar">
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tableFixHeadLista">
                                                <data-table class="tw:w-full tw-tabla tw-tabla-compacta tw:px-2" :data="datos" :columns-to-display="gridColumns" :filter-key="searchQuery">
                                                    <template slot="Cuenta" scope="alumno">
                                                        <div class="tw:pt-2">@{{ alumno.entry.no_cuenta }}</div>
                                                    </template>
                                                    <template slot="Nombre" scope="alumno">
                                                        <div class="tw:pt-2">@{{ alumno.entry.ap }} @{{ alumno.entry.am }} @{{ alumno.entry.nom }}</div>
                                                    </template>
                                                    <template slot="No.hijos" scope="alumno">
                                                        <div class="tw:pt-2">@{{ alumno.entry.no_hijos-1 }}</div>
                                                    </template>
                                                    <template slot="Trabaja" scope="alumno">
                                                        <div v-if="alumno.entry.trabaja == 1">
                                                            <div class="tw:pt-2">Si</div>
                                                        </div>
                                                        <div v-else>
                                                            <div class="tw:pt-2">No</div>
                                                        </div>
                                                    </template>
                                                    <template slot="Alcoholismo" scope="alumno">
                                                        <div v-if="alumno.entry.id_expbebidas == 1">
                                                            <div class="tw:pt-2">Nunca</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.id_expbebidas == 2">
                                                            <div class="tw:pt-2">Rara vez</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.id_expbebidas == 3">
                                                            <div class="tw:pt-2">A veces</div>
                                                        </div>
                                                        <div v-else>
                                                            <div class="tw:pt-2">Frecuentemente</div>
                                                        </div>
                                                    </template>
                                                    <template slot="No.Repeticiones" scope="alumno">
                                                        <div v-if="alumno.entry.tot_repe == NULL">
                                                            <div class="tw:pt-2">0</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.tot_repe == 1">
                                                            <div class="tw:pt-2">0</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.tot_repe == 2">
                                                            <div class="tw:pt-2">1</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.tot_repe == 3">
                                                            <div class="tw:pt-2">2</div>
                                                        </div>
                                                        <div v-else>
                                                            <div class="tw:pt-2">3 o más</div>
                                                        </div>
                                                    </template>
                                                    <template slot="No.Especiales" scope="alumno">
                                                        <div v-if="alumno.entry.tot_espe == NULL">
                                                            <div class="tw:pt-2">0</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.tot_espe == 1">
                                                            <div class="tw:pt-2">0</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.tot_espe == 2">
                                                            <div class="tw:pt-2">1</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.tot_espe == 3">
                                                            <div class="tw:pt-2">2</div>
                                                        </div>
                                                        <div v-else>
                                                            <div class="tw:pt-2">3 o más</div>
                                                        </div>
                                                    </template>
                                                    <template slot="Total Especiales" scope="alumno">
                                                        <div v-if="alumno.entry.gen_espe == NULL">
                                                            <div class="tw:pt-2">0</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.gen_espe == 1">
                                                            <div class="tw:pt-2">0</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.gen_espe == 2">
                                                            <div class="tw:pt-2">1</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.gen_espe == 3">
                                                            <div class="tw:pt-2">2</div>
                                                        </div>
                                                        <div v-else>
                                                            <div class="tw:pt-2">3 o más</div>
                                                        </div>
                                                    </template>
                                                    <template slot="Probabilidad" scope="alumno">
                                                        <div v-if="alumno.entry.id_carrera_v+alumno.entry.sexo_v+alumno.entry.id_estado_civil_v+
                                                        alumno.entry.no_hijos_v+alumno.entry.no_hermanos_v+alumno.entry.enfermedad_cronica_v+
                                                        alumno.entry.trabaja_v+alumno.entry.practica_deporte_v+alumno.entry.actividades_culturales_v+
                                                        alumno.entry.etnia_indigena_v+alumno.entry.lugar_nacimientos_v+alumno.entry.nivel_economico_v+
                                                        alumno.entry.sostiene_economia_hogar_v+alumno.entry.tegusta_carrera_elegida_v+
                                                        alumno.entry.beca_v+alumno.entry.estado_v+alumno.entry.id_expbebidas_v+
                                                        alumno.entry.poblacion_v+alumno.entry.ant_inst_v+alumno.entry.satisfaccion_c_v+
                                                        alumno.entry.materias_repeticion_v+alumno.entry.tot_repe_v+ alumno.entry.materias_especial_v+
                                                        alumno.entry.tot_espe_v+alumno.entry.gen_espe_v >= 70.0">
                                                            <div class="tw:pt-2 tw:text-gray-800 tw:dark:text-white/90" style="background: #e02224">@{{ alumno.entry.id_carrera_v+alumno.entry.sexo_v+alumno.entry.id_estado_civil_v+
                                                                alumno.entry.no_hijos_v+alumno.entry.no_hermanos_v+alumno.entry.enfermedad_cronica_v+
                                                                alumno.entry.trabaja_v+alumno.entry.practica_deporte_v+alumno.entry.actividades_culturales_v+
                                                                alumno.entry.etnia_indigena_v+alumno.entry.lugar_nacimientos_v+alumno.entry.nivel_economico_v+
                                                                alumno.entry.sostiene_economia_hogar_v+alumno.entry.tegusta_carrera_elegida_v+
                                                                alumno.entry.beca_v+alumno.entry.estado_v+alumno.entry.id_expbebidas_v+
                                                                alumno.entry.poblacion_v+alumno.entry.ant_inst_v+alumno.entry.satisfaccion_c_v+
                                                                alumno.entry.materias_repeticion_v+alumno.entry.tot_repe_v+ alumno.entry.materias_especial_v+
                                                                alumno.entry.tot_espe_v+alumno.entry.gen_espe_v}}</div>
                                                        </div>
                                                        <div v-else-if="alumno.entry.id_carrera_v+alumno.entry.sexo_v+alumno.entry.id_estado_civil_v+
                                                        alumno.entry.no_hijos_v+alumno.entry.no_hermanos_v+alumno.entry.enfermedad_cronica_v+
                                                        alumno.entry.trabaja_v+alumno.entry.practica_deporte_v+alumno.entry.actividades_culturales_v+
                                                        alumno.entry.etnia_indigena_v+alumno.entry.lugar_nacimientos_v+alumno.entry.nivel_economico_v+
                                                        alumno.entry.sostiene_economia_hogar_v+alumno.entry.tegusta_carrera_elegida_v+
                                                        alumno.entry.beca_v+alumno.entry.estado_v+alumno.entry.id_expbebidas_v+
                                                        alumno.entry.poblacion_v+alumno.entry.ant_inst_v+alumno.entry.satisfaccion_c_v+
                                                        alumno.entry.materias_repeticion_v+alumno.entry.tot_repe_v+ alumno.entry.materias_especial_v+
                                                        alumno.entry.tot_espe_v+alumno.entry.gen_espe_v >= 60.0">
                                                            <div class="tw:pt-2" style="background: #e9c423">@{{ alumno.entry.id_carrera_v+alumno.entry.sexo_v+alumno.entry.id_estado_civil_v+
                                                                alumno.entry.no_hijos_v+alumno.entry.no_hermanos_v+alumno.entry.enfermedad_cronica_v+
                                                                alumno.entry.trabaja_v+alumno.entry.practica_deporte_v+alumno.entry.actividades_culturales_v+
                                                                alumno.entry.etnia_indigena_v+alumno.entry.lugar_nacimientos_v+alumno.entry.nivel_economico_v+
                                                                alumno.entry.sostiene_economia_hogar_v+alumno.entry.tegusta_carrera_elegida_v+
                                                                alumno.entry.beca_v+alumno.entry.estado_v+alumno.entry.id_expbebidas_v+
                                                                alumno.entry.poblacion_v+alumno.entry.ant_inst_v+alumno.entry.satisfaccion_c_v+
                                                                alumno.entry.materias_repeticion_v+alumno.entry.tot_repe_v+ alumno.entry.materias_especial_v+
                                                                alumno.entry.tot_espe_v+alumno.entry.gen_espe_v}}</div>
                                                        </div>
                                                        <div v-else="alumno.entry.id_carrera_v+alumno.entry.sexo_v+alumno.entry.id_estado_civil_v+
                                                        alumno.entry.no_hijos_v+alumno.entry.no_hermanos_v+alumno.entry.enfermedad_cronica_v+
                                                        alumno.entry.trabaja_v+alumno.entry.practica_deporte_v+alumno.entry.actividades_culturales_v+
                                                        alumno.entry.etnia_indigena_v+alumno.entry.lugar_nacimientos_v+alumno.entry.nivel_economico_v+
                                                        alumno.entry.sostiene_economia_hogar_v+alumno.entry.tegusta_carrera_elegida_v+
                                                        alumno.entry.beca_v+alumno.entry.estado_v+alumno.entry.id_expbebidas_v+
                                                        alumno.entry.poblacion_v+alumno.entry.ant_inst_v+alumno.entry.satisfaccion_c_v+
                                                        alumno.entry.materias_repeticion_v+alumno.entry.tot_repe_v+ alumno.entry.materias_especial_v+
                                                        alumno.entry.tot_espe_v+alumno.entry.gen_espe_v">
                                                            <div class="tw:pt-2" style="background: #5bc013">@{{ alumno.entry.id_carrera_v+alumno.entry.sexo_v+alumno.entry.id_estado_civil_v+
                                                                alumno.entry.no_hijos_v+alumno.entry.no_hermanos_v+alumno.entry.enfermedad_cronica_v+
                                                                alumno.entry.trabaja_v+alumno.entry.practica_deporte_v+alumno.entry.actividades_culturales_v+
                                                                alumno.entry.etnia_indigena_v+alumno.entry.lugar_nacimientos_v+alumno.entry.nivel_economico_v+
                                                                alumno.entry.sostiene_economia_hogar_v+alumno.entry.tegusta_carrera_elegida_v+
                                                                alumno.entry.beca_v+alumno.entry.estado_v+alumno.entry.id_expbebidas_v+
                                                                alumno.entry.poblacion_v+alumno.entry.ant_inst_v+alumno.entry.satisfaccion_c_v+
                                                                alumno.entry.materias_repeticion_v+alumno.entry.tot_repe_v+ alumno.entry.materias_especial_v+
                                                                alumno.entry.tot_espe_v+alumno.entry.gen_espe_v}}</div>
                                                        </div>
                                                    </template>
                                                    <template slot="nodata">
                                                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:font-semibold tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700 tw:text-center">Ningún dato encontrado</div>
                                                    </template>
                                                </data-table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tw:p-5 tw:sm:p-6" v-if="datos.length==0">
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw:w-full tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:text-center tw:px-2">
                                        <h5 class="tw:font-semibold">Los estudiantes no han completado su expediente</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        Vue.use(DataTable);
        new Vue({
            el: "#ind",
            created: function () {
                this.lista = false;
                this.menugrupos = true;
                this.menu = false;
                this.getTut();
            },
            data: {
                searchQuery: '',
                gridColumns: ['Cuenta', 'Nombre', 'No.hijos', 'Trabaja', 'Alcoholismo','No.Repeticiones','No.Especiales','Total Especiales','Probabilidad'],
                rut: "/tutorias/probabilidad",
                grup: "/tutorias/grupos",
                veralu: "/tutorias/ver",
                datos: [],
                grupos: [],
                alumnog: [],
                vista: [],
                periodos: [],
                semestres: [],
                carreras: [],
                grupo: [],
            },
            methods: {
                getTut: function () {
                    axios.get(this.grup).then(response => {
                        this.grupos = response.data;
                    }).catch(error => {
                    });
                },
                getlista: function (grupo) {
                    this.idca = grupo.id_carrera;
                    this.idasigna = grupo.id_asigna_generacion;
                    this.carrera = grupo.nombre;
                    this.gen = " GENERACIÓN " + grupo.generacion + " GRUPO " + grupo.grupo;
                    this.gene = " GENERACIÓN " + grupo.generacion;
                    this.getAlumnos();
                },
                getAlumnos: function () {
                    axios.post(this.rut, {
                        id_asigna_generacion: this.idasigna,
                        id_carrera: this.idca
                    }).then(response => {
                        this.menugrupos = false;
                        this.menu = true;
                        this.lista = true;
                        this.plan = false;
                        this.listacanaliza = false;
                        this.graficas = false;
                        this.datos = response.data;
                        this.nuevos = response.data;
                    }).catch(error => {
                    });
                },
            },
        });
    </script>
</div>
@endsection