@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:w-full" id="ind" x-ignore>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-show="menugrupos==true">
            <div class="tw:w-full tw:px-2">
                <div align="center">
                    <h3>Reporte Semestral</h3>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-3/12 tw:pt-6 tw:px-2" v-for="grupo in grupos">
                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4 tw:text-center tw:font-semibold"> @{{ grupo.nombre }}</div>
                            <div class="tw:p-5 tw:sm:p-6 tw:text-center">
                                <h5 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">Generación @{{ grupo.generacion }}</h5>
                                <p class="card-text">Grupo @{{ grupo.grupo }}</p>
                                <a href="#" @click="getlista(grupo)" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Ver</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-show="menu==true">
            <div class="tw:w-full tw:px-2">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:pb-4 tw:px-2">
                         <div class="tw:w-full tw:pb-4 tw:px-2">
                            <i class="fas fa-chevron-left h5"></i>
                            <a href="{{url('/tutorias/repsemestral')}}" class="h6 tw:font-semibold tw:pb-1">{{\Illuminate\Support\Facades\Session::get('tutor')>1?'Regresar':'Regresar'}}</a>
                        </div>
                    </div>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:px-2">
                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-9/12 tw:text-center tw:font-semibold tw:px-2">@{{ carrera }}</div>
                                    </div>
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4"><div class="tw:w-9/12 tw:text-center tw:px-2">@{{ gen }}</div></div>
                                </div>
                                <div class="tw:p-5 tw:sm:p-6">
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
                                                <div class="tw:w-1/12 tw:ml-[41.6667%] tw:px-2">
                                                    <button @click="pdf()" target="_blank" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:float-right tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="tooltip" data-placement="bottom" title="Generar Reporte">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tableFixHeadLista">
                                                <data-table class="tw:w-full tw-tabla tw-tabla-compacta tw:px-2" :data="datos" :columns-to-display="gridColumns" :filter-key="searchQuery">
                                                    <template slot="Cuenta" scope="alumno">
                                                        <div class="tw:text-center">
                                                             @{{ alumno.entry.cuenta }}
                                                        </div>
                                                    </template>
                                                    <template slot="Nombre" scope="alumno">
                                                        <div class="tw:text-center">@{{ alumno.entry.apaterno }} @{{ alumno.entry.amaterno}} @{{ alumno.entry.nombre }}</div>
                                                    </template>
                                                    <template slot="Reporte" scope="alumno">
                                                        <div class="tw:text-center" v-if="alumno.entry.conteo==true">
                                                            {{--
                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-800 tw:dark:text-white/90 tw:ring-1 tw:ring-gray-400 tw:ring-inset tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                                    @click="reporte(alumno.entry)" data-toggle="tooltip" data-placement="bottom" title="Agregar al reporte">+</button>
                                                         --}}
                                                        </div>
                                                        <div class="tw:text-center" v-else>

                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-green-700 tw:dark:text-green-400 tw:ring-1 tw:ring-green-300 tw:ring-inset tw:hover:bg-green-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                                    @click="reporte(alumno.entry)" data-toggle="tooltip" data-placement="bottom" title="Agregar al reporte">+</button>

                                                        </div>
                                                    </template>
                                                    <template slot="Actualizar" scope="alumno">
                                                        <div class="tw:text-center" v-if="alumno.entry.conteo==true">
                                                        <div class="tw:text-center">
                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                            @click="reporteactualiza(alumno.entry)" data-toggle="tooltip"
                                                            data-placement="bottom"
                                                            title="Editar datos"><i class="fas fa-edit"></i>
                                                            </button>
                                                        </div>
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
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @include('tutorias.profesor.modalreportesemestral')
        @include('tutorias.profesor.modalreportesemactualiza')
    </div>
    <script type="text/javascript">
        Vue.use(DataTable);
        new Vue({
            el: "#ind",
            created: function () {
                this.getTut();
            },
            data: {
                searchQuery: '',
                gridColumns: ['Cuenta', 'Nombre','Reporte','Actualizar'],
                ruts: "/tutorias/reportealum",
                grup: "/tutorias/grupos",
                vereporte: "/tutorias/verepo",
                envdatos: "/tutorias/sendreporte",
                vereporteact: "/tutorias/updatereporte",
                envdatosactualiza: "/tutorias/envirepactu",
                pdfrep: "/tutorias/pdf/pdfreportegen",
                datos: [],
                grupos: [],
                menugrupos: true,
                report:{
                      ver:{
                        id_asigna_generacion:"",
                        nombre:"",
                        apaterno:"",
                        amaterno:"",
                        cuenta:"",
                        beca:"",
                        materias_repeticion:"",
                        materias_especial:"",
                        estado:"",
                      },
                },
                actual:{
                    otro:{
                        id_asigna_generacion:"",
                        cuenta:"",
                        tutoria_grupal:"",
                        tutoria_individual:"",
                        beca:"",
                        materias_repeticion:"",
                        materias_especial:"",
                        academico:"",
                        medico:"",
                        psicologico:"",
                        estado:"",
                        observaciones:"",
                    },
                },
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
                    axios.post(this.ruts, {
                        id_asigna_generacion: this.idasigna,
                        id_carrera: this.idca
                    }).then(response => {
                        this.menugrupos = false;
                        this.menu = true;
                        this.lista = true;
                        this.datos = response.data;
                        this.nuevos = response.data;
                    }).catch(error => {
                    });
                },
                reporte:function(alumno){
                    axios.post(this.vereporte, {id_alu: alumno.id_alumno,
                                                id:alumno.id_asigna_generacion}).then(response => {
                        this.report.ver.id_asigna_generacion = response.data.ver[0].id_asigna_generacion;
                        this.report.ver.nombre = response.data.ver[0].nombre;
                        this.report.ver.apaterno = response.data.ver[0].apaterno;
                        this.report.ver.amaterno = response.data.ver[0].amaterno;
                        this.report.ver.cuenta = response.data.ver[0].cuenta;
                        this.report.ver.beca = response.data.ver[0].beca;
                        this.report.ver.materias_repeticion = response.data.ver[0].materias_repeticion;
                        this.report.ver.materias_especial = response.data.ver[0].materias_especial;
                        this.report.ver.estado = response.data.ver[0].estado;
                        $("#modalreportesemestral").modal("show");
                    });
                },
                enviadatos:function(){
                    axios.post(this.envdatos,  {
                                    id_asigna_generacion: this.report.ver.id_asigna_generacion,
                                    nombre:this.report.ver.nombre,
                                    apaterno:this.report.ver.apaterno,
                                    amaterno:this.report.ver.amaterno,
                                    cuenta:this.report.ver.cuenta,
                                    beca:this.report.ver.beca,
                                    materias_repeticion:this.report.ver.materias_repeticion,
                                    materias_especial:this.report.ver.materias_especial,
                                    estado:this.report.ver.estado,
                                    tutoria_grupal:this.tutoria_grupal,
                                    tutoria_individual:this.tutoria_individual,
                                    academico:this.academico,
                                    medico:this.medico,
                                    psicologico:this.psicologico,
                                    observaciones:this.observaciones,
                                    })
                    .then(response => {
                        $("#modalreportesemestral").modal("hide");
                        this.tutoria_grupal="";
                        this.tutoria_individual="";
                        this.academico="";
                        this.medico="";
                        this.psicologico="";
                        this.observaciones="";
                        this.popToast('Datos Agregados al reporte');
                        this.getAlumnos();
                    });
                },
                reporteactualiza:function(alumno){
                    axios.post(this.vereporteact, {id_alu: alumno.id_alumno,
                                                id:alumno.id_asigna_generacion}).then(response => {
                        this.actual.otro.id_asigna_generacion = response.data.otro[0].id_asigna_generacion;
                        this.actual.otro.cuenta = response.data.otro[0].cuenta;
                        this.actual.otro.tutoria_grupal = response.data.otro[0].tutoria_grupal;
                        this.actual.otro.tutoria_individual = response.data.otro[0].tutoria_individual;
                        this.actual.otro.beca = response.data.otro[0].beca;
                        this.actual.otro.materias_repeticion = response.data.otro[0].materias_repeticion;
                        this.actual.otro.materias_especial = response.data.otro[0].materias_especial;
                        this.actual.otro.academico = response.data.otro[0].academico;
                        this.actual.otro.medico = response.data.otro[0].medico;
                        this.actual.otro.psicologico = response.data.otro[0].psicologico;
                        this.actual.otro.estado = response.data.otro[0].estado;
                        this.actual.otro.observaciones = response.data.otro[0].observaciones;
                        $("#modalreportesemactualiza").modal("show");
                    });
                },
                enviactualizar:function(){
                    axios.post(this.envdatosactualiza,  {
                                    id_asigna_generacion: this.actual.otro.id_asigna_generacion,
                                    cuenta:this.actual.otro.cuenta,
                                    tutoria_grupal:this.actual.otro.tutoria_grupal,
                                    tutoria_individual:this.actual.otro.tutoria_individual,
                                    beca:this.actual.otro.beca,
                                    materias_repeticion:this.actual.otro.materias_repeticion,
                                    materias_especial:this.actual.otro.materias_especial,
                                    academico:this.actual.otro.academico,
                                    medico:this.actual.otro.medico,
                                    psicologico:this.actual.otro.psicologico,
                                    estado:this.actual.otro.estado,
                                    observaciones:this.actual.otro.observaciones,
                                    })
                    .then(response => {
                        $("#modalreportesemactualiza").modal("hide");
                        this.popToast('Datos Actualizados');
                        this.getAlumnos();
                    });
                },
                pdf: function () {
                    axios.post(this.pdfrep, {id_asigna_generacion: this.idasigna,
                                             id_carrera:this.idca}, {
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/pdf'
                        },
                        responseType: "blob"
                    }).then(response => {
                        console.log(response.data);
                        const blob = new Blob([response.data], {type: 'application/pdf'});
                        const objectUrl = URL.createObjectURL(blob);
                        window.open(objectUrl)
                    });
                },
                popToast(Mensaje) {
                    const h = this.$createElement;
                    const vNodesMsg = h(
                        'p',
                        { class: ['text-center', 'mb-0'] },
                        [
                            h('b-spinner', { props: { type: 'grow', small: true } }),
                            h('strong', {}, Mensaje),
                            h('b-spinner', { props: { type: 'grow', small: true } })
                        ]
                    );
                    this.$bvToast.toast([vNodesMsg], {
                        solid: true,
                        variant: 'success',
                        toaster:'b-toaster-top-full',
                        noCloseButton: true,
                        noHoverPause:false,
                        autoHideDelay:'2000',
                    });
                },
            },
        });
    </script>
</div>
@endsection